<?php

namespace App\Http\Controllers;

use App\Models\ForumDiskusi;
use App\Models\KategoriForum;
use Illuminate\Http\Request;

class ForumDiskusiController extends Controller
{
    public function index(Request $request)
    {
        $query = ForumDiskusi::with(['user', 'kategori']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_topik', 'like', '%' . $search . '%')
                ->orWhere('isi_topik', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori_forum', $request->kategori);
        }

        if ($request->sort === 'terlama') {
            $query->oldest('created_at');
        } elseif ($request->sort === 'judul_az') {
            $query->orderBy('judul_topik', 'asc');
        } elseif ($request->sort === 'judul_za') {
            $query->orderBy('judul_topik', 'desc');
        } else {
            $query->latest('created_at');
        }

        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $forumDiskusi = $query->paginate($perPage)->withQueryString();
        $kategoriForum = KategoriForum::orderBy('nama_kategori')->get();
        return view('forum-diskusi.index', compact('forumDiskusi', 'kategoriForum', 'perPage'));
    }

    public function create()
    {
        $kategoriForum = KategoriForum::orderBy('nama_kategori')->get();

        return view('forum-diskusi.create', compact('kategoriForum'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_forum' => 'required|exists:tbl_kategori_forum,id_kategori_forum',
            'judul_topik' => 'required|string|max:150',
            'isi_topik' => 'required|string',
        ], [
            'id_kategori_forum.required' => 'Kategori forum wajib dipilih.',
            'judul_topik.required' => 'Judul topik wajib diisi.',
            'isi_topik.required' => 'Isi topik wajib diisi.',
        ]);

        ForumDiskusi::create([
            'id_user' => session('id_user'),
            'id_kategori_forum' => $request->id_kategori_forum,
            'judul_topik' => $request->judul_topik,
            'isi_topik' => $request->isi_topik,
        ]);

        return redirect()->route('forum-diskusi.index')
            ->with('success', 'Topik diskusi berhasil ditambahkan.');
    }

    public function show($id)
    {
        $forum = ForumDiskusi::with([
            'user',
            'kategori',
            'tanggapanDiskusi.user',
            'tanggapanDiskusi.verifikasi'
        ])->findOrFail($id);
    
        return view('forum-diskusi.show', compact('forum'));
    }

    public function edit($id)
    {
        $forum = ForumDiskusi::findOrFail($id);
        $kategoriForum = KategoriForum::orderBy('nama_kategori')->get();

        if ($forum->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah topik ini.');
        }

        return view('forum-diskusi.edit', compact('forum', 'kategoriForum'));
    }

    public function update(Request $request, $id)
    {
        $forum = ForumDiskusi::findOrFail($id);

        if ($forum->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah topik ini.');
        }

        $request->validate([
            'id_kategori_forum' => 'required|exists:tbl_kategori_forum,id_kategori_forum',
            'judul_topik' => 'required|string|max:150',
            'isi_topik' => 'required|string',
        ]);

        $forum->update([
            'id_kategori_forum' => $request->id_kategori_forum,
            'judul_topik' => $request->judul_topik,
            'isi_topik' => $request->isi_topik,
        ]);

        return redirect()->route('forum-diskusi.show', $forum->id_forum)
            ->with('success', 'Topik diskusi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $forum = ForumDiskusi::findOrFail($id);

        if ($forum->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.index')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus topik ini.');
        }

        $forum->delete();

        return redirect()->route('forum-diskusi.index')
            ->with('success', 'Topik diskusi berhasil dihapus.');
    }
}