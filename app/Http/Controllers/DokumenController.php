<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumen::with(['user', 'kategori']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_dokumen', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori_dokumen', $request->kategori);
        }

        if ($request->filled('label')) {
            if ($request->label === 'terverifikasi') {
                $query->where('status_verifikasi', 'terverifikasi');
            } elseif ($request->label === 'belum') {
                $query->where('status_verifikasi', 'belum terverifikasi');
            }
        }

        if ($request->sort === 'terlama') {
            $query->oldest('created_at');
        } elseif ($request->sort === 'judul_az') {
            $query->orderBy('judul_dokumen', 'asc');
        } elseif ($request->sort === 'judul_za') {
            $query->orderBy('judul_dokumen', 'desc');
        } else {
            $query->latest('created_at');
        }

        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $dokumen = $query->paginate($perPage)->withQueryString();
        $kategoriDokumen = KategoriDokumen::orderBy('nama_kategori')->get();
        return view('dokumen.index', compact('dokumen', 'kategoriDokumen', 'perPage'));
    }

    public function create()
    {
        $kategoriDokumen = KategoriDokumen::orderBy('nama_kategori')->get();

        return view('dokumen.create', compact('kategoriDokumen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_dokumen' => 'required|exists:tbl_kategori_dokumen,id_kategori_dokumen',
            'judul_dokumen' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'file_dokumen' => 'required|file|mimes:pdf|max:10240',
        ], [
            'id_kategori_dokumen.required' => 'Kategori dokumen wajib dipilih.',
            'judul_dokumen.required' => 'Judul dokumen wajib diisi.',
            'file_dokumen.required' => 'File dokumen wajib diunggah.',
            'file_dokumen.mimes' => 'File dokumen harus berformat PDF.',
            'file_dokumen.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $file = $request->file('file_dokumen');
        $path = $file->store('dokumen', 'public');

        Dokumen::create([
            'id_user' => session('id_user'),
            'id_kategori_dokumen' => $request->id_kategori_dokumen,
            'judul_dokumen' => $request->judul_dokumen,
            'deskripsi' => $request->deskripsi,
            'file_dokumen' => $path,
            'tipe_file' => $file->getClientOriginalExtension(),
            'ukuran_file' => $file->getSize(),
            'status_verifikasi' => 'belum terverifikasi',
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function show($id)
    {
        $dokumen = Dokumen::with(['user', 'kategori', 'verifikasi'])->findOrFail($id);
    
        return view('dokumen.show', compact('dokumen'));
    }

    public function edit($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        if ($dokumen->id_user != session('id_user')) {
            return redirect()->route('dokumen.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah dokumen ini.');
        }
        $kategoriDokumen = KategoriDokumen::orderBy('nama_kategori')->get();

        return view('dokumen.edit', compact('dokumen', 'kategoriDokumen'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = Dokumen::findOrFail($id);
        if ($dokumen->id_user != session('id_user')) {
            return redirect()->route('dokumen.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah dokumen ini.');
        }

        $request->validate([
            'id_kategori_dokumen' => 'required|exists:tbl_kategori_dokumen,id_kategori_dokumen',
            'judul_dokumen' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'file_dokumen' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = [
            'id_kategori_dokumen' => $request->id_kategori_dokumen,
            'judul_dokumen' => $request->judul_dokumen,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('file_dokumen')) {
            if ($dokumen->file_dokumen && Storage::disk('public')->exists($dokumen->file_dokumen)) {
                Storage::disk('public')->delete($dokumen->file_dokumen);
            }

            $file = $request->file('file_dokumen');
            $path = $file->store('dokumen', 'public');

            $data['file_dokumen'] = $path;
            $data['tipe_file'] = $file->getClientOriginalExtension();
            $data['ukuran_file'] = $file->getSize();
            $data['status_verifikasi'] = 'belum terverifikasi';
        }

        $dokumen->update($data);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        if ($dokumen->id_user != session('id_user')) {
            return redirect()->route('dokumen.index')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        if ($dokumen->file_dokumen && Storage::disk('public')->exists($dokumen->file_dokumen)) {
            Storage::disk('public')->delete($dokumen->file_dokumen);
        }

        $dokumen->delete();

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    public function download($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if (!$dokumen->file_dokumen || !Storage::disk('public')->exists($dokumen->file_dokumen)) {
            return redirect()->route('dokumen.index')
                ->with('error', 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('public')->download($dokumen->file_dokumen, $dokumen->judul_dokumen . '.pdf');
    }
}