<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\KategoriDokumen;
use App\Models\Dokumen;

class KategoriDokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriDokumen::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->sort === 'terlama') {
            $query->orderBy('id_kategori_dokumen', 'asc');
        } elseif ($request->sort === 'nama_az') {
            $query->orderBy('nama_kategori', 'asc');
        } elseif ($request->sort === 'nama_za') {
            $query->orderBy('nama_kategori', 'desc');
        } else {
            $query->orderBy('id_kategori_dokumen', 'desc');
        }

        $perPage = $request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $kategoriDokumen = $query->paginate($perPage)->withQueryString();

        return view('kategori-dokumen.index', compact('kategoriDokumen', 'perPage'));
    }

    public function create()
    {
        return view('kategori-dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_dokumen', 'nama_kategori'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori dokumen sudah digunakan.',
        ]);

        KategoriDokumen::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-dokumen.index')
            ->with('success', 'Kategori dokumen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriDokumen::findOrFail($id);

        return view('kategori-dokumen.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriDokumen::findOrFail($id);

        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_dokumen', 'nama_kategori')->ignore($id, 'id_kategori_dokumen'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori dokumen sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-dokumen.index')
            ->with('success', 'Kategori dokumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriDokumen::findOrFail($id);

        $digunakan = Dokumen::where('id_kategori_dokumen', $id)->exists();

        if ($digunakan) {
            return back()->with('error', 'Kategori dokumen tidak dapat dihapus karena masih digunakan oleh dokumen.');
        }

        $kategori->delete();

        return redirect()->route('kategori-dokumen.index')->with('success', 'Kategori dokumen berhasil dihapus.');
    }
}