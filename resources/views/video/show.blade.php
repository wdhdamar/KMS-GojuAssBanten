@extends('layouts.app')

@section('title', 'Detail Video - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-play-circle me-2 text-danger"></i>
                Detail Video Pengetahuan
            </h3>
            <p class="page-subtitle mb-0">
                Informasi detail video, label verifikasi, dan partisi materi.
            </p>
        </div>

        <a href="{{ route('video.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-2">{{ $video->judul_video }}</h4>

                    <div class="text-muted small mb-3">
                        <i class="bi bi-folder me-1"></i>
                        {{ $video->kategori->nama_kategori ?? '-' }}

                        <span class="mx-2">•</span>

                        <i class="bi bi-person me-1"></i>
                        {{ $video->user->nama ?? '-' }}

                        <span class="mx-2">•</span>

                        <i class="bi bi-calendar me-1"></i>
                        {{ $video->created_at }}
                    </div>

                    @if($video->status_verifikasi === 'terverifikasi')
                        <div class="alert alert-success">
                            <strong>
                                <i class="bi bi-patch-check-fill me-1"></i>
                                Terverifikasi oleh Dewan Guru
                            </strong>

                            @php
                                $verifikasiTerakhir = $video->verifikasi->last();
                            @endphp

                            @if($verifikasiTerakhir && $verifikasiTerakhir->catatan)
                                <div class="mt-2">
                                    <strong>Catatan Verifikasi:</strong><br>
                                    {{ $verifikasiTerakhir->catatan }}
                                </div>
                            @endif
                        </div>

                        @if(session('nama_role') === 'Dewan Guru')
                            <form action="{{ route('verifikasi.video.batalkan', $video->id_video) }}" method="POST" class="mb-3">
                                @csrf
                                <button type="button" class="btn btn-outline-danger btn-sm" data-confirm="Batalkan label verifikasi video ini?">
                                    <i class="bi bi-x-circle me-1"></i> Batalkan Verifikasi
                                </button>
                            </form>
                        @endif
                    @else
                        @if(session('nama_role') === 'Dewan Guru')
                            <div class="card border-success mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="bi bi-patch-check me-1"></i>
                                        Verifikasi Video
                                    </h5>

                                    <form action="{{ route('verifikasi.video', $video->id_video) }}" method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label">Catatan Verifikasi</label>
                                            <textarea name="catatan" rows="3" class="form-control" placeholder="Catatan opsional"></textarea>
                                        </div>

                                        <button type="button" class="btn btn-success" data-confirm="Beri label terverifikasi pada video ini?">
                                            <i class="bi bi-patch-check-fill me-1"></i>
                                            Beri Label Terverifikasi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endif

                    @if($video->deskripsi)
                        <div class="mb-3">
                            <h6>Deskripsi</h6>
                            <p class="mb-0">{{ $video->deskripsi }}</p>
                        </div>
                    @endif

                    <div class="mb-3">
                        @if($video->tipe_video === 'file' && $video->file_video)
                            <div class="ratio ratio-16x9 bg-dark rounded overflow-hidden">
                                <video id="videoPlayer" controls>
                                    <source src="{{ route('video.stream', $video->id_video) }}" type="video/mp4">
                                    Browser tidak mendukung pemutar video.
                                </video>
                            </div>
                        @elseif($video->tipe_video === 'tautan' && $video->tautan_video)
                            <div class="alert alert-info mb-0">
                                <p class="mb-2">Video ini tersedia melalui tautan eksternal.</p>
                                <a href="{{ $video->tautan_video }}" target="_blank" class="btn btn-info">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>
                                    Buka Tautan Video
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                Video tidak tersedia.
                            </div>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('video.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Video
                        </a>

                        @if($video->id_user == session('id_user') && in_array(session('nama_role'), ['Dewan Guru', 'Pelatih Cabang']))
                            <a href="{{ route('video.edit', $video->id_video) }}" class="btn btn-warning">
                                <i class="bi bi-pencil-square me-1"></i> Edit Video
                            </a>

                            @if($video->tipe_video === 'file' && session('id_user') == $video->id_user)
                                <a href="{{ route('partisi-video.index', $video->id_video) }}" class="btn btn-primary">
                                    <i class="bi bi-list-ul me-1"></i> Kelola Partisi
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>
                        <i class="bi bi-list-ol me-1"></i>
                        Partisi Video
                    </strong>
                </div>

                <div class="card-body">
                    @if($video->tipe_video === 'file' && $video->file_video)
                        @if($video->partisiVideo->count() > 0)
                            <div class="list-group">
                                @foreach($video->partisiVideo as $partisi)
                                    @php
                                        $waktu = explode(':', $partisi->waktu_mulai);
                                        $jam = (int) ($waktu[0] ?? 0);
                                        $menit = (int) ($waktu[1] ?? 0);
                                        $detik = (int) ($waktu[2] ?? 0);
                                        $totalDetik = ($jam * 3600) + ($menit * 60) + $detik;
                                    @endphp

                                    <button type="button" class="list-group-item list-group-item-action" onclick="putarPartisi({{ $totalDetik }})">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>{{ $partisi->urutan }}. {{ $partisi->judul_partisi }}</strong>
                                                <div class="small text-muted">
                                                    {{ $partisi->waktu_mulai }} - {{ $partisi->waktu_selesai }}
                                                </div>

                                                @if($partisi->deskripsi)
                                                    <div class="small mt-1">
                                                        {{ \Illuminate\Support\Str::limit($partisi->deskripsi, 80) }}
                                                    </div>
                                                @endif
                                            </div>

                                            <i class="bi bi-play-circle text-danger"></i>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Video ini belum memiliki partisi.
                            </p>
                        @endif
                    @elseif($video->tipe_video === 'tautan')
                        <p class="text-muted mb-0">
                            Partisi video hanya tersedia untuk video yang diunggah sebagai file MP4.
                        </p>
                    @else
                        <p class="text-muted mb-0">
                            Video tidak tersedia.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function putarPartisi(totalDetik) {
            const video = document.getElementById('videoPlayer');

            if (!video) {
                alert('Pemutar video tidak tersedia.');
                return;
            }

            const detik = Number(totalDetik);

            function seekDanPutar() {
                video.pause();
                video.currentTime = detik;

                setTimeout(function () {
                    video.play();
                }, 300);
            }

            if (video.readyState >= 1) {
                seekDanPutar();
            } else {
                video.addEventListener('loadedmetadata', seekDanPutar, { once: true });
                video.load();
            }
        }
    </script>
@endpush