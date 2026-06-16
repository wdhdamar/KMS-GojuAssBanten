<?php

namespace App\Http\Controllers;

use App\Models\PartisiVideo;
use App\Models\Video;
use Illuminate\Http\Request;

class PartisiVideoController extends Controller
{
    public function index($id_video)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        $partisiVideo = PartisiVideo::where('id_video', $id_video)
            ->orderBy('urutan')
            ->orderBy('waktu_mulai')
            ->get();

        return view('partisi-video.index', compact('video', 'partisiVideo'));
    }

    public function create($id_video)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        return view('partisi-video.create', compact('video'));
    }

    public function store(Request $request, $id_video)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        $request->validate([
            'judul_partisi' => 'required|string|max:150',
            'waktu_mulai' => 'required|date_format:H:i:s',
            'waktu_selesai' => 'required|date_format:H:i:s|after:waktu_mulai',
            'deskripsi' => 'nullable|string',
            'urutan' => 'required|integer|min:1',
        ], [
            'judul_partisi.required' => 'Judul partisi wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format waktu mulai harus HH:MM:SS.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Format waktu selesai harus HH:MM:SS.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
            'urutan.required' => 'Urutan wajib diisi.',
        ]);

        PartisiVideo::create([
            'id_video' => $video->id_video,
            'judul_partisi' => $request->judul_partisi,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan,
        ]);

        return redirect()->route('partisi-video.index', $video->id_video)
            ->with('success', 'Partisi video berhasil ditambahkan.');
    }

    public function edit($id_video, $id_partisi)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        $partisi = PartisiVideo::where('id_video', $id_video)
            ->where('id_partisi', $id_partisi)
            ->firstOrFail();

        return view('partisi-video.edit', compact('video', 'partisi'));
    }

    public function update(Request $request, $id_video, $id_partisi)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        $partisi = PartisiVideo::where('id_video', $id_video)
            ->where('id_partisi', $id_partisi)
            ->firstOrFail();

        $request->validate([
            'judul_partisi' => 'required|string|max:150',
            'waktu_mulai' => 'required|date_format:H:i:s',
            'waktu_selesai' => 'required|date_format:H:i:s|after:waktu_mulai',
            'deskripsi' => 'nullable|string',
            'urutan' => 'required|integer|min:1',
        ], [
            'judul_partisi.required' => 'Judul partisi wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format waktu mulai harus HH:MM:SS.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Format waktu selesai harus HH:MM:SS.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
            'urutan.required' => 'Urutan wajib diisi.',
        ]);

        $partisi->update([
            'judul_partisi' => $request->judul_partisi,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'deskripsi' => $request->deskripsi,
            'urutan' => $request->urutan,
        ]);

        return redirect()->route('partisi-video.index', $video->id_video)
            ->with('success', 'Partisi video berhasil diperbarui.');
    }

    public function destroy($id_video, $id_partisi)
    {
        $video = Video::findOrFail($id_video);

        $aksesDitolak = $this->validasiAksesPartisi($video);

        if ($aksesDitolak) {
            return $aksesDitolak;
        }

        $partisi = PartisiVideo::where('id_video', $id_video)
            ->where('id_partisi', $id_partisi)
            ->firstOrFail();

        $partisi->delete();

        return redirect()->route('partisi-video.index', $video->id_video)
            ->with('success', 'Partisi video berhasil dihapus.');
    }

    private function cekAksesPartisi(Video $video)
    {
        if ($video->tipe_video !== 'file') {
            return redirect()->route('video.show', $video->id_video)
                ->with('error', 'Partisi hanya tersedia untuk video yang diunggah sebagai file.');
        }

        if ($video->id_user != session('id_user')) {
            return redirect()->route('video.show', $video->id_video)
                ->with('error', 'Anda tidak memiliki akses untuk mengelola partisi video ini.');
        }

        return null;
    }

    private function validasiAksesPartisi(Video $video)
    {
        if ($video->tipe_video !== 'file') {
            return redirect()->route('video.show', $video->id_video)
                ->with('error', 'Partisi hanya tersedia untuk video yang diunggah sebagai file.');
        }

        if ($video->id_user != session('id_user')) {
            return redirect()->route('video.show', $video->id_video)
                ->with('error', 'Anda tidak memiliki akses untuk mengelola partisi video ini.');
        }

        return null;
    }
}