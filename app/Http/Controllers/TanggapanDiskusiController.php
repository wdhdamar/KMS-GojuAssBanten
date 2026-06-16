<?php

namespace App\Http\Controllers;

use App\Models\ForumDiskusi;
use App\Models\TanggapanDiskusi;
use Illuminate\Http\Request;

class TanggapanDiskusiController extends Controller
{
    public function store(Request $request, $id_forum)
    {
        $forum = ForumDiskusi::findOrFail($id_forum);

        $request->validate([
            'isi_tanggapan' => 'required|string',
        ], [
            'isi_tanggapan.required' => 'Isi tanggapan wajib diisi.',
        ]);

        TanggapanDiskusi::create([
            'id_forum' => $forum->id_forum,
            'id_user' => session('id_user'),
            'isi_tanggapan' => $request->isi_tanggapan,
            'status_verifikasi' => 'belum terverifikasi',
        ]);

        return redirect()->route('forum-diskusi.show', $forum->id_forum)
            ->with('success', 'Tanggapan berhasil dikirim.');
    }

    public function edit($id_forum, $id_tanggapan)
    {
        $forum = ForumDiskusi::findOrFail($id_forum);

        $tanggapan = TanggapanDiskusi::where('id_forum', $id_forum)
            ->where('id_tanggapan', $id_tanggapan)
            ->firstOrFail();

        if ($tanggapan->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.show', $forum->id_forum)
                ->with('error', 'Anda tidak memiliki akses untuk mengubah tanggapan ini.');
        }

        return view('tanggapan-diskusi.edit', compact('forum', 'tanggapan'));
    }

    public function update(Request $request, $id_forum, $id_tanggapan)
    {
        $forum = ForumDiskusi::findOrFail($id_forum);

        $tanggapan = TanggapanDiskusi::where('id_forum', $id_forum)
            ->where('id_tanggapan', $id_tanggapan)
            ->firstOrFail();

        if ($tanggapan->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.show', $forum->id_forum)
                ->with('error', 'Anda tidak memiliki akses untuk mengubah tanggapan ini.');
        }

        $request->validate([
            'isi_tanggapan' => 'required|string',
        ], [
            'isi_tanggapan.required' => 'Isi tanggapan wajib diisi.',
        ]);

        $tanggapan->update([
            'isi_tanggapan' => $request->isi_tanggapan,
            'status_verifikasi' => 'belum terverifikasi',
        ]);

        return redirect()->route('forum-diskusi.show', $forum->id_forum)
            ->with('success', 'Tanggapan berhasil diperbarui.');
    }

    public function destroy($id_forum, $id_tanggapan)
    {
        $forum = ForumDiskusi::findOrFail($id_forum);

        $tanggapan = TanggapanDiskusi::where('id_forum', $id_forum)
            ->where('id_tanggapan', $id_tanggapan)
            ->firstOrFail();

        if ($tanggapan->id_user != session('id_user')) {
            return redirect()->route('forum-diskusi.show', $forum->id_forum)
                ->with('error', 'Anda tidak memiliki akses untuk menghapus tanggapan ini.');
        }

        $tanggapan->delete();

        return redirect()->route('forum-diskusi.show', $forum->id_forum)
            ->with('success', 'Tanggapan berhasil dihapus.');
    }
}