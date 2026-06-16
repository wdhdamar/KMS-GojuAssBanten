@extends('layouts.app')

@section('title', 'Partisi Video - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-list-ol me-2 text-danger"></i>
                Partisi Video
            </h3>
            <p class="page-subtitle mb-0">
                Kelola pembagian materi berdasarkan waktu pada video.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('video.show', $video->id_video) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Video
            </a>

            <a href="{{ route('partisi-video.create', $video->id_video) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Partisi
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-1">{{ $video->judul_video }}</h5>
            <p class="text-muted mb-0">
                Daftar partisi untuk video ini akan digunakan sebagai penanda waktu saat pemutaran video.
            </p>
        </div>
    </div>

    {{-- Desktop / Tablet Table --}}
    <div class="card shadow-sm d-none d-md-block">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th style="width: 90px;">Urutan</th>
                            <th>Judul Partisi</th>
                            <th>Waktu</th>
                            <th>Deskripsi</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partisiVideo as $index => $partisi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $partisi->urutan }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $partisi->judul_partisi }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $partisi->waktu_mulai }} - {{ $partisi->waktu_selesai }}
                                    </span>
                                </td>
                                <td>
                                    {{ $partisi->deskripsi ? \Illuminate\Support\Str::limit($partisi->deskripsi, 80) : '-' }}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('partisi-video.edit', [$video->id_video, $partisi->id_partisi]) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('partisi-video.destroy', [$video->id_video, $partisi->id_partisi]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus partisi video ini?">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada partisi video.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Mobile Card List --}}
    <div class="d-md-none">
        @forelse($partisiVideo as $partisi)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h5 class="mb-1">{{ $partisi->judul_partisi }}</h5>
                            <div class="text-muted small">
                                Urutan {{ $partisi->urutan }}
                            </div>
                        </div>

                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-clock me-1"></i>
                            {{ $partisi->waktu_mulai }}
                        </span>
                    </div>

                    <div class="small text-muted mb-2">
                        <i class="bi bi-clock-history me-1"></i>
                        {{ $partisi->waktu_mulai }} - {{ $partisi->waktu_selesai }}
                    </div>

                    @if($partisi->deskripsi)
                        <p class="small mb-3">
                            {{ \Illuminate\Support\Str::limit($partisi->deskripsi, 120) }}
                        </p>
                    @endif

                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('partisi-video.edit', [$video->id_video, $partisi->id_partisi]) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>

                        <form action="{{ route('partisi-video.destroy', [$video->id_video, $partisi->id_partisi]) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus partisi video ini?">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Belum ada partisi video.
                </div>
            </div>
        @endforelse
    </div>
@endsection