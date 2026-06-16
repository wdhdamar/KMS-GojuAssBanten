<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Video;
use App\Models\ForumDiskusi;
use App\Models\TanggapanDiskusi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDokumen = Dokumen::count();
        $totalVideo = Video::count();
        $totalForum = ForumDiskusi::count();

        $totalTerverifikasi = Dokumen::where('status_verifikasi', 'terverifikasi')->count()
            + Video::where('status_verifikasi', 'terverifikasi')->count()
            + TanggapanDiskusi::where('status_verifikasi', 'terverifikasi')->count();

        return view('dashboard', compact(
            'totalDokumen',
            'totalVideo',
            'totalForum',
            'totalTerverifikasi'
        ));
    }
}