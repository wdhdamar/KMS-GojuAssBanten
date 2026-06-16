<?php

namespace App\Http\Controllers;

use App\Models\KategoriForum;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\ForumDiskusi;

class KategoriForumController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriForum::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->sort === 'terlama') {
            $query->orderBy('id_kategori_forum', 'asc');
        } elseif ($request->sort === 'nama_az') {
            $query->orderBy('nama_kategori', 'asc');
        } elseif ($request->sort === 'nama_za') {
            $query->orderBy('nama_kategori', 'desc');
        } else {
            $query->orderBy('id_kategori_forum', 'desc');
        }

        $perPage = $request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $kategoriForum = $query->paginate($perPage)->withQueryString();

        return view('kategori-forum.index', compact('kategoriForum', 'perPage'));
    }

    public function create()
    {
        return view('kategori-forum.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_forum', 'nama_kategori'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori forum sudah digunakan.',
        ]);

        KategoriForum::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-forum.index')
            ->with('success', 'Kategori forum berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriForum::findOrFail($id);

        return view('kategori-forum.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriForum::findOrFail($id);

        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_kategori_forum', 'nama_kategori')->ignore($id, 'id_kategori_forum'),
            ],
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori forum sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kategori-forum.index')
            ->with('success', 'Kategori forum berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriForum::findOrFail($id);

        $digunakan = ForumDiskusi::where('id_kategori_forum', $id)->exists();

        if ($digunakan) {
            return back()->with('error', 'Kategori forum tidak dapat dihapus karena masih digunakan oleh forum diskusi.');
        }

        $kategori->delete();

        return redirect()->route('kategori-forum.index')->with('success', 'Kategori forum berhasil dihapus.');
    }
}
