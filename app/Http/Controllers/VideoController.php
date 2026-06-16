<?php

namespace App\Http\Controllers;

use App\Models\KategoriVideo;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with(['user', 'kategori']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_video', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori_video', $request->kategori);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe_video', $request->tipe);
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
            $query->orderBy('judul_video', 'asc');
        } elseif ($request->sort === 'judul_za') {
            $query->orderBy('judul_video', 'desc');
        } else {
            $query->latest('created_at');
        }

        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $video = $query->paginate($perPage)->withQueryString();
        $kategoriVideo = KategoriVideo::orderBy('nama_kategori')->get();
        return view('video.index', compact('video', 'kategoriVideo', 'perPage'));
    }

    public function create()
    {
        $kategoriVideo = KategoriVideo::orderBy('nama_kategori')->get();

        return view('video.create', compact('kategoriVideo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_video' => 'required|exists:tbl_kategori_video,id_kategori_video',
            'judul_video' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tipe_video' => 'required|in:file,tautan',
            'file_video' => 'required_if:tipe_video,file|nullable|file|mimes:mp4|max:51200',
            'tautan_video' => 'required_if:tipe_video,tautan|nullable|url|max:255',
        ], [
            'id_kategori_video.required' => 'Kategori video wajib dipilih.',
            'judul_video.required' => 'Judul video wajib diisi.',
            'tipe_video.required' => 'Tipe video wajib dipilih.',
            'file_video.required_if' => 'File video wajib diunggah jika tipe video adalah file.',
            'file_video.mimes' => 'File video harus berformat MP4.',
            'file_video.max' => 'Ukuran file video maksimal 50 MB.',
            'tautan_video.required_if' => 'Tautan video wajib diisi jika tipe video adalah tautan.',
            'tautan_video.url' => 'Format tautan video tidak valid.',
        ]);

        $path = null;

        if ($request->tipe_video === 'file' && $request->hasFile('file_video')) {
            $path = $request->file('file_video')->store('video', 'public');
        }

        Video::create([
            'id_user' => session('id_user'),
            'id_kategori_video' => $request->id_kategori_video,
            'judul_video' => $request->judul_video,
            'deskripsi' => $request->deskripsi,
            'file_video' => $path,
            'tautan_video' => $request->tipe_video === 'tautan' ? $request->tautan_video : null,
            'tipe_video' => $request->tipe_video,
            'status_verifikasi' => 'belum terverifikasi',
        ]);

        return redirect()->route('video.index')
            ->with('success', 'Video berhasil ditambahkan.');
    }

    public function show($id)
    {
        $video = Video::with(['user', 'kategori', 'partisiVideo', 'verifikasi'])
            ->findOrFail($id);
    
        return view('video.show', compact('video'));
    }

    public function stream($id)
    {
        $video = Video::findOrFail($id);

        if (!$video->file_video || !Storage::disk('public')->exists($video->file_video)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($video->file_video);

        return response()->file($path, [
            'Content-Type' => 'video/mp4',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        if ($video->id_user != session('id_user')) {
            return redirect()->route('video.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah video ini.');
        }
        $kategoriVideo = KategoriVideo::orderBy('nama_kategori')->get();

        return view('video.edit', compact('video', 'kategoriVideo'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);
        if ($video->id_user != session('id_user')) {
            return redirect()->route('video.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah video ini.');
        }

        $request->validate([
            'id_kategori_video' => 'required|exists:tbl_kategori_video,id_kategori_video',
            'judul_video' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tipe_video' => 'required|in:file,tautan',
            'file_video' => 'nullable|file|mimes:mp4|max:51200',
            'tautan_video' => 'nullable|url|max:255',
        ]);

        if ($request->tipe_video === 'file' && !$video->file_video && !$request->hasFile('file_video')) {
            return back()->withErrors(['file_video' => 'File video wajib diunggah jika tipe video adalah file.'])->withInput();
        }

        if ($request->tipe_video === 'tautan' && !$request->tautan_video) {
            return back()->withErrors(['tautan_video' => 'Tautan video wajib diisi jika tipe video adalah tautan.'])->withInput();
        }

        $data = [
            'id_kategori_video' => $request->id_kategori_video,
            'judul_video' => $request->judul_video,
            'deskripsi' => $request->deskripsi,
            'tipe_video' => $request->tipe_video,
            'status_verifikasi' => 'belum terverifikasi',
        ];

        if ($request->tipe_video === 'file') {
            $data['tautan_video'] = null;

            if ($request->hasFile('file_video')) {
                if ($video->file_video && Storage::disk('public')->exists($video->file_video)) {
                    Storage::disk('public')->delete($video->file_video);
                }

                $data['file_video'] = $request->file('file_video')->store('video', 'public');
            }
        }

        if ($request->tipe_video === 'tautan') {
            if ($video->file_video && Storage::disk('public')->exists($video->file_video)) {
                Storage::disk('public')->delete($video->file_video);
            }

            $data['file_video'] = null;
            $data['tautan_video'] = $request->tautan_video;
        }

        $video->update($data);

        return redirect()->route('video.index')
            ->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        if ($video->id_user != session('id_user')) {
            return redirect()->route('video.index')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus video ini.');
        }

        if ($video->file_video && Storage::disk('public')->exists($video->file_video)) {
            Storage::disk('public')->delete($video->file_video);
        }

        $video->delete();

        return redirect()->route('video.index')
            ->with('success', 'Video berhasil dihapus.');
    }
}