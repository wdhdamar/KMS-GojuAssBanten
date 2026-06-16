<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KategoriDokumenController;
use App\Http\Controllers\KategoriVideoController;
use App\Http\Controllers\KategoriForumController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\PartisiVideoController;
use App\Http\Controllers\ForumDiskusiController;
use App\Http\Controllers\TanggapanDiskusiController;
use App\Http\Controllers\VerifikasiPengetahuanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('check.login');

Route::middleware(['check.login', 'check.role:Pengurus Sekretariat'])->group(function () {
    Route::get('/kelola-pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/kelola-pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/kelola-pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/kelola-pengguna/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/kelola-pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::put('/kelola-pengguna/{id}/nonaktifkan', [PenggunaController::class, 'nonaktifkan'])->name('pengguna.nonaktifkan');

    Route::get('/kategori-dokumen', [KategoriDokumenController::class, 'index'])->name('kategori-dokumen.index');
    Route::get('/kategori-dokumen/create', [KategoriDokumenController::class, 'create'])->name('kategori-dokumen.create');
    Route::post('/kategori-dokumen', [KategoriDokumenController::class, 'store'])->name('kategori-dokumen.store');
    Route::get('/kategori-dokumen/{id}/edit', [KategoriDokumenController::class, 'edit'])->name('kategori-dokumen.edit');
    Route::put('/kategori-dokumen/{id}', [KategoriDokumenController::class, 'update'])->name('kategori-dokumen.update');
    Route::delete('/kategori-dokumen/{id}', [KategoriDokumenController::class, 'destroy'])->name('kategori-dokumen.destroy');

    Route::get('/kategori-video', [KategoriVideoController::class, 'index'])->name('kategori-video.index');
    Route::get('/kategori-video/create', [KategoriVideoController::class, 'create'])->name('kategori-video.create');
    Route::post('/kategori-video', [KategoriVideoController::class, 'store'])->name('kategori-video.store');
    Route::get('/kategori-video/{id}/edit', [KategoriVideoController::class, 'edit'])->name('kategori-video.edit');
    Route::put('/kategori-video/{id}', [KategoriVideoController::class, 'update'])->name('kategori-video.update');
    Route::delete('/kategori-video/{id}', [KategoriVideoController::class, 'destroy'])->name('kategori-video.destroy');

    Route::get('/kategori-forum', [KategoriForumController::class, 'index'])->name('kategori-forum.index');
    Route::get('/kategori-forum/create', [KategoriForumController::class, 'create'])->name('kategori-forum.create');
    Route::post('/kategori-forum', [KategoriForumController::class, 'store'])->name('kategori-forum.store');
    Route::get('/kategori-forum/{id}/edit', [KategoriForumController::class, 'edit'])->name('kategori-forum.edit');
    Route::put('/kategori-forum/{id}', [KategoriForumController::class, 'update'])->name('kategori-forum.update');
    Route::delete('/kategori-forum/{id}', [KategoriForumController::class, 'destroy'])->name('kategori-forum.destroy');
});

Route::middleware(['check.login', 'check.role:Dewan Guru,Pelatih Cabang'])->group(function () {
    Route::get('/video/create', [VideoController::class, 'create'])->name('video.create');
    Route::post('/video', [VideoController::class, 'store'])->name('video.store');
    Route::get('/video/{id}/edit', [VideoController::class, 'edit'])->name('video.edit');
    Route::put('/video/{id}', [VideoController::class, 'update'])->name('video.update');
    Route::delete('/video/{id}', [VideoController::class, 'destroy'])->name('video.destroy');

    Route::get('/video/{id_video}/partisi', [PartisiVideoController::class, 'index'])->name('partisi-video.index');
    Route::get('/video/{id_video}/partisi/create', [PartisiVideoController::class, 'create'])->name('partisi-video.create');
    Route::post('/video/{id_video}/partisi', [PartisiVideoController::class, 'store'])->name('partisi-video.store');
    Route::get('/video/{id_video}/partisi/{id_partisi}/edit', [PartisiVideoController::class, 'edit'])->name('partisi-video.edit');
    Route::put('/video/{id_video}/partisi/{id_partisi}', [PartisiVideoController::class, 'update'])->name('partisi-video.update');
    Route::delete('/video/{id_video}/partisi/{id_partisi}', [PartisiVideoController::class, 'destroy'])->name('partisi-video.destroy');
});

Route::middleware(['check.login'])->group(function () {
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::get('/dokumen/create', [DokumenController::class, 'create'])->name('dokumen.create');
    Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::get('/dokumen/{id}', [DokumenController::class, 'show'])->name('dokumen.show');
    Route::get('/dokumen/{id}/edit', [DokumenController::class, 'edit'])->name('dokumen.edit');
    Route::put('/dokumen/{id}', [DokumenController::class, 'update'])->name('dokumen.update');
    Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
    Route::get('/dokumen/{id}/download', [DokumenController::class, 'download'])->name('dokumen.download');

    Route::get('/video', [VideoController::class, 'index'])->name('video.index');
    Route::get('/video/{id}/stream', [VideoController::class, 'stream'])->name('video.stream');
    Route::get('/video/{id}', [VideoController::class, 'show'])->name('video.show');

    Route::get('/forum-diskusi', [ForumDiskusiController::class, 'index'])->name('forum-diskusi.index');
    Route::get('/forum-diskusi/create', [ForumDiskusiController::class, 'create'])->name('forum-diskusi.create');
    Route::post('/forum-diskusi', [ForumDiskusiController::class, 'store'])->name('forum-diskusi.store');
    Route::get('/forum-diskusi/{id}', [ForumDiskusiController::class, 'show'])->name('forum-diskusi.show');
    Route::get('/forum-diskusi/{id}/edit', [ForumDiskusiController::class, 'edit'])->name('forum-diskusi.edit');
    Route::put('/forum-diskusi/{id}', [ForumDiskusiController::class, 'update'])->name('forum-diskusi.update');
    Route::delete('/forum-diskusi/{id}', [ForumDiskusiController::class, 'destroy'])->name('forum-diskusi.destroy');

    Route::post('/forum-diskusi/{id_forum}/tanggapan', [TanggapanDiskusiController::class, 'store'])->name('tanggapan-diskusi.store');
    Route::get('/forum-diskusi/{id_forum}/tanggapan/{id_tanggapan}/edit', [TanggapanDiskusiController::class, 'edit'])->name('tanggapan-diskusi.edit');
    Route::put('/forum-diskusi/{id_forum}/tanggapan/{id_tanggapan}', [TanggapanDiskusiController::class, 'update'])->name('tanggapan-diskusi.update');
    Route::delete('/forum-diskusi/{id_forum}/tanggapan/{id_tanggapan}', [TanggapanDiskusiController::class, 'destroy'])->name('tanggapan-diskusi.destroy');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/password', [ProfilController::class, 'editPassword'])->name('profil.password.edit');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password.update');
});

Route::middleware(['check.login', 'check.role:Dewan Guru'])->group(function () {
    Route::get('/verifikasi-pengetahuan', [VerifikasiPengetahuanController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi-pengetahuan/dokumen/{id}', [VerifikasiPengetahuanController::class, 'verifikasiDokumen'])->name('verifikasi.dokumen');
    Route::post('/verifikasi-pengetahuan/video/{id}', [VerifikasiPengetahuanController::class, 'verifikasiVideo'])->name('verifikasi.video');
    Route::post('/verifikasi-pengetahuan/tanggapan/{id}', [VerifikasiPengetahuanController::class, 'verifikasiTanggapan'])->name('verifikasi.tanggapan');
    Route::post('/verifikasi-pengetahuan/dokumen/{id}/batalkan', [VerifikasiPengetahuanController::class, 'batalkanDokumen'])->name('verifikasi.dokumen.batalkan');
    Route::post('/verifikasi-pengetahuan/video/{id}/batalkan', [VerifikasiPengetahuanController::class, 'batalkanVideo'])->name('verifikasi.video.batalkan');
    Route::post('/verifikasi-pengetahuan/tanggapan/{id}/batalkan', [VerifikasiPengetahuanController::class, 'batalkanTanggapan'])->name('verifikasi.tanggapan.batalkan');
});