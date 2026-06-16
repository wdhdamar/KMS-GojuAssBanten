<?php

namespace App\Http\Controllers;

use App\Models\KategoriVideo;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Video;

class KategoriVideoController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriVideo::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->sort === 'terlama') {
            $query->orderBy('id_kategori_video', 'asc');
        } elseif ($request->sort === 'nama_az') {
            $query->orderBy('nama_kategori', 'asc');
        } elseif ($request->sort === 'nama_za') {
            $query->orderBy('nama_kategori', 'desc');
        } else {
            $query->orderBy('id_kategori_video', 'desc');
        }

        $perPage = $request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $kategoriVideo = $query->paginate($perPage)->withQueryString();

        return view('kategori-video.index', compact('kategoriVideo', 'perPage'));
    }

    public function create()
    {
        return view('kategori-video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_video', 'nama_kategori'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori video sudah digunakan.',
        ]);

        KategoriVideo::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-video.index')
            ->with('success', 'Kategori video berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriVideo::findOrFail($id);

        return view('kategori-video.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriVideo::findOrFail($id);

        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_video', 'nama_kategori')->ignore($id, 'id_kategori_video'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori video sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-video.index')
            ->with('success', 'Kategori video berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriVideo::findOrFail($id);

        $digunakan = Video::where('id_kategori_video', $id)->exists();

        if ($digunakan) {
            return back()->with('error', 'Kategori video tidak dapat dihapus karena masih digunakan oleh video.');
        }

        $kategori->delete();

        return redirect()->route('kategori-video.index')->with('success', 'Kategori video berhasil dihapus.');
    }
}
