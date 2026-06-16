@extends('layouts.app')

@section('title', 'Dashboard - KMS Goju Ass Banten')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h3 class="page-title mb-1">
                        Dashboard Knowledge Management System
                    </h3>
                    <p class="page-subtitle mb-0">
                        Selamat datang, <strong>{{ session('nama') }}</strong>. Anda login sebagai
                        <strong>{{ session('nama_role') }}</strong>.
                    </p>
                </div>

                <div class="text-md-end">
                    <span class="badge bg-danger">
                        KMS Goju Ass Banten
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Dokumen</p>
                            <h3 class="mb-0">{{ $totalDokumen }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                             style="width: 48px; height: 48px;">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Video</p>
                            <h3 class="mb-0">{{ $totalVideo }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                             style="width: 48px; height: 48px;">
                            <i class="bi bi-play-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Topik Forum</p>
                            <h3 class="mb-0">{{ $totalForum }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                             style="width: 48px; height: 48px;">
                            <i class="bi bi-chat-dots fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Terverifikasi</p>
                            <h3 class="mb-0">{{ $totalTerverifikasi }}</h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                             style="width: 48px; height: 48px;">
                            <i class="bi bi-patch-check-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="mb-3 text-danger">
                        <i class="bi bi-file-earmark-text fs-2"></i>
                    </div>
                    <h5>Dokumen Pengetahuan</h5>
                    <p class="text-muted">
                        Kelola dan akses dokumen pengetahuan organisasi.
                    </p>
                    <a href="{{ route('dokumen.index') }}" class="btn btn-primary btn-sm">
                        Buka Dokumen
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="mb-3 text-danger">
                        <i class="bi bi-play-circle fs-2"></i>
                    </div>
                    <h5>Video Pengetahuan</h5>
                    <p class="text-muted">
                        Akses video pengetahuan dan partisi materi.
                    </p>
                    <a href="{{ route('video.index') }}" class="btn btn-primary btn-sm">
                        Buka Video
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="mb-3 text-danger">
                        <i class="bi bi-chat-dots fs-2"></i>
                    </div>
                    <h5>Forum Diskusi</h5>
                    <p class="text-muted">
                        Diskusi dan berbagi pengetahuan antar pengguna.
                    </p>
                    <a href="{{ route('forum-diskusi.index') }}" class="btn btn-primary btn-sm">
                        Buka Forum
                    </a>
                </div>
            </div>
        </div>

        @if(session('nama_role') === 'Pengurus Sekretariat')
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3 text-danger">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                        <h5>Kelola Pengguna</h5>
                        <p class="text-muted">
                            Tambah, ubah, dan nonaktifkan akun pengguna.
                        </p>
                        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">
                            Kelola Pengguna
                        </a>
                    </div>
                </div>
            </div>
        @endif

        @if(session('nama_role') === 'Dewan Guru')
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3 text-success">
                            <i class="bi bi-patch-check-fill fs-2"></i>
                        </div>
                        <h5>Verifikasi Pengetahuan</h5>
                        <p class="text-muted">
                            Berikan label terverifikasi pada pengetahuan yang valid.
                        </p>
                        <a href="{{ route('verifikasi.index') }}" class="btn btn-success btn-sm">
                            Buka Verifikasi
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection