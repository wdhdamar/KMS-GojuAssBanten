<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Video;
use App\Models\TanggapanDiskusi;
use App\Models\VerifikasiPengetahuan;
use Illuminate\Http\Request;

class VerifikasiPengetahuanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 20, 50])) {
            $perPage = 5;
        }

        $dokumenQuery = Dokumen::with(['user', 'kategori'])
            ->where('status_verifikasi', 'belum terverifikasi');

        if ($request->filled('search_dokumen')) {
            $searchDokumen = $request->search_dokumen;

            $dokumenQuery->where(function ($q) use ($searchDokumen) {
                $q->where('judul_dokumen', 'like', '%' . $searchDokumen . '%')
                ->orWhere('deskripsi', 'like', '%' . $searchDokumen . '%')
                ->orWhereHas('kategori', function ($kategori) use ($searchDokumen) {
                    $kategori->where('nama_kategori', 'like', '%' . $searchDokumen . '%');
                })
                ->orWhereHas('user', function ($user) use ($searchDokumen) {
                    $user->where('nama', 'like', '%' . $searchDokumen . '%');
                });
            });
        }

        $videoQuery = Video::with(['user', 'kategori'])
            ->where('status_verifikasi', 'belum terverifikasi');

        if ($request->filled('search_video')) {
            $searchVideo = $request->search_video;

            $videoQuery->where(function ($q) use ($searchVideo) {
                $q->where('judul_video', 'like', '%' . $searchVideo . '%')
                ->orWhere('deskripsi', 'like', '%' . $searchVideo . '%')
                ->orWhereHas('kategori', function ($kategori) use ($searchVideo) {
                    $kategori->where('nama_kategori', 'like', '%' . $searchVideo . '%');
                })
                ->orWhereHas('user', function ($user) use ($searchVideo) {
                    $user->where('nama', 'like', '%' . $searchVideo . '%');
                });
            });
        }

        $tanggapanQuery = TanggapanDiskusi::with(['user', 'forum'])
            ->where('status_verifikasi', 'belum terverifikasi');

        if ($request->filled('search_tanggapan')) {
            $searchTanggapan = $request->search_tanggapan;

            $tanggapanQuery->where(function ($q) use ($searchTanggapan) {
                $q->where('isi_tanggapan', 'like', '%' . $searchTanggapan . '%')
                ->orWhereHas('forum', function ($forum) use ($searchTanggapan) {
                    $forum->where('judul_topik', 'like', '%' . $searchTanggapan . '%');
                })
                ->orWhereHas('user', function ($user) use ($searchTanggapan) {
                    $user->where('nama', 'like', '%' . $searchTanggapan . '%');
                });
            });
        }

        $dokumen = $dokumenQuery
            ->latest('created_at')
            ->paginate($perPage, ['*'], 'dokumen_page')
            ->withQueryString();

        $video = $videoQuery
            ->latest('created_at')
            ->paginate($perPage, ['*'], 'video_page')
            ->withQueryString();

        $tanggapan = $tanggapanQuery
            ->latest('created_at')
            ->paginate($perPage, ['*'], 'tanggapan_page')
            ->withQueryString();

        return view('verifikasi.index', compact(
            'dokumen',
            'video',
            'tanggapan',
            'perPage'
        ));
    }

    public function verifikasiDokumen(Request $request, $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $dokumen->update([
            'status_verifikasi' => 'terverifikasi',
        ]);

        VerifikasiPengetahuan::create([
            'id_user' => session('id_user'),
            'id_dokumen' => $dokumen->id_dokumen,
            'id_video' => null,
            'id_tanggapan' => null,
            'tanggal_verifikasi' => now(),
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Dokumen berhasil diberi label terverifikasi.');
    }

    public function verifikasiVideo(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $video->update([
            'status_verifikasi' => 'terverifikasi',
        ]);

        VerifikasiPengetahuan::create([
            'id_user' => session('id_user'),
            'id_dokumen' => null,
            'id_video' => $video->id_video,
            'id_tanggapan' => null,
            'tanggal_verifikasi' => now(),
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Video berhasil diberi label terverifikasi.');
    }

    public function verifikasiTanggapan(Request $request, $id)
    {
        $tanggapan = TanggapanDiskusi::findOrFail($id);

        $tanggapan->update([
            'status_verifikasi' => 'terverifikasi',
        ]);

        VerifikasiPengetahuan::create([
            'id_user' => session('id_user'),
            'id_dokumen' => null,
            'id_video' => null,
            'id_tanggapan' => $tanggapan->id_tanggapan,
            'tanggal_verifikasi' => now(),
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Tanggapan berhasil diberi label terverifikasi.');
    }

    public function batalkanDokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);
    
        $dokumen->update([
            'status_verifikasi' => 'belum terverifikasi',
        ]);
    
        VerifikasiPengetahuan::where('id_dokumen', $dokumen->id_dokumen)->delete();
    
        return redirect()->route('dokumen.show', $dokumen->id_dokumen)
            ->with('success', 'Label verifikasi dokumen berhasil dibatalkan.');
    }
    
    public function batalkanVideo($id)
    {
        $video = Video::findOrFail($id);
    
        $video->update([
            'status_verifikasi' => 'belum terverifikasi',
        ]);
    
        VerifikasiPengetahuan::where('id_video', $video->id_video)->delete();
    
        return redirect()->route('video.show', $video->id_video)
            ->with('success', 'Label verifikasi video berhasil dibatalkan.');
    }
    
    public function batalkanTanggapan($id)
    {
        $tanggapan = TanggapanDiskusi::findOrFail($id);
    
        $tanggapan->update([
            'status_verifikasi' => 'belum terverifikasi',
        ]);
    
        VerifikasiPengetahuan::where('id_tanggapan', $tanggapan->id_tanggapan)->delete();
    
        return redirect()->route('forum-diskusi.show', $tanggapan->id_forum)
            ->with('success', 'Label verifikasi tanggapan berhasil dibatalkan.');
    }
}