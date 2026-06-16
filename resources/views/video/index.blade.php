@extends('layouts.app')

@section('title', 'Video Pengetahuan - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-play-circle me-2 text-danger"></i>
                Video Pengetahuan
            </h3>
            <p class="page-subtitle mb-0">
                Daftar video pengetahuan dan materi pembelajaran yang tersedia dalam sistem.
            </p>
        </div>

        @if(in_array(session('nama_role'), ['Dewan Guru', 'Pelatih Cabang']))
            <div class="mobile-full-button">
                <a href="{{ route('video.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Video
                </a>
            </div>
        @endif
    </div>

    <div class="d-md-none mb-3">
        <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterVideo">
            <i class="bi bi-funnel me-1"></i> Filter & Pencarian

            @if(request('search') || request('kategori') || request('tipe') || request('label') || request('sort') || request('per_page'))
                <span class="badge bg-danger ms-1">Aktif</span>
            @endif
        </button>
    </div>

    <div class="collapse d-md-block" id="filterVideo">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('video.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Cari Video</label>
                            <input 
                                type="text" 
                                name="search" 
                                class="form-control" 
                                value="{{ request('search') }}" 
                                placeholder="Cari judul atau deskripsi..."
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoriVideo as $kategori)
                                    <option value="{{ $kategori->id_kategori_video }}" {{ request('kategori') == $kategori->id_kategori_video ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Tipe</label>
                            <select name="tipe" class="form-select">
                                <option value="">Semua Tipe</option>
                                <option value="file" {{ request('tipe') == 'file' ? 'selected' : '' }}>
                                    File
                                </option>
                                <option value="tautan" {{ request('tipe') == 'tautan' ? 'selected' : '' }}>
                                    Tautan
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Label</label>
                            <select name="label" class="form-select">
                                <option value="">Semua</option>
                                <option value="terverifikasi" {{ request('label') == 'terverifikasi' ? 'selected' : '' }}>
                                    Terverifikasi
                                </option>
                                <option value="belum" {{ request('label') == 'belum' ? 'selected' : '' }}>
                                    Belum Terverifikasi
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Urutkan</label>
                            <select name="sort" class="form-select">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>
                                    Terbaru
                                </option>
                                <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>
                                    Terlama
                                </option>
                                <option value="judul_az" {{ request('sort') == 'judul_az' ? 'selected' : '' }}>
                                    Judul A-Z
                                </option>
                                <option value="judul_za" {{ request('sort') == 'judul_za' ? 'selected' : '' }}>
                                    Judul Z-A
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Tampil</label>
                            <select name="per_page" class="form-select">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    @if(request('search') || request('kategori') || request('tipe') || request('label') || request('sort') || request('per_page'))
                        <div class="mt-3">
                            <a href="{{ route('video.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                            </a>
                        </div>
                    @endif
                </form>
            </div>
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
                            <th>Judul Video</th>
                            <th>Kategori</th>
                            <th>Pengunggah</th>
                            <th>Tipe</th>
                            <th>Label</th>
                            <th style="width: 240px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($video as $index => $item)
                            <tr>
                                <td>{{ $video->firstItem() + $index }}</td>

                                <td>
                                    <strong>{{ $item->judul_video }}</strong>

                                    @if($item->deskripsi)
                                        <br>
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                                        </small>
                                    @endif
                                </td>

                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->user->nama ?? '-' }}</td>

                                <td>
                                    @if($item->tipe_video === 'file')
                                        <span class="badge bg-primary">
                                            <i class="bi bi-file-play me-1"></i> File
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-link-45deg me-1"></i> Tautan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_verifikasi === 'terverifikasi')
                                        <span class="badge bg-success">
                                            <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('video.show', $item->id_video) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>

                                        @if($item->id_user == session('id_user') && in_array(session('nama_role'), ['Dewan Guru', 'Pelatih Cabang']))
                                            <a href="{{ route('video.edit', $item->id_video) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>

                                            <form action="{{ route('video.destroy', $item->id_video) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus video ini?">
                                                    <i class="bi bi-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data video.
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
        @forelse($video as $item)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h5 class="mb-1">{{ $item->judul_video }}</h5>
                            <div class="text-muted small">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </div>
                        </div>

                        @if($item->tipe_video === 'file')
                            <span class="badge bg-primary">
                                <i class="bi bi-file-play me-1"></i> File
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-link-45deg me-1"></i> Tautan
                            </span>
                        @endif
                    </div>

                    @if($item->status_verifikasi === 'terverifikasi')
                        <div class="mb-2">
                            <span class="badge bg-success">
                                <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi
                            </span>
                        </div>
                    @endif

                    @if($item->deskripsi)
                        <p class="small mb-2">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}
                        </p>
                    @endif

                    <div class="small text-muted mb-3">
                        <i class="bi bi-person me-1"></i>
                        {{ $item->user->nama ?? '-' }}
                    </div>

                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('video.show', $item->id_video) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye me-1"></i> Detail
                        </a>

                        @if($item->id_user == session('id_user') && in_array(session('nama_role'), ['Dewan Guru', 'Pelatih Cabang']))
                            <a href="{{ route('video.edit', $item->id_video) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>

                            <form action="{{ route('video.destroy', $item->id_video) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus video ini?">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Belum ada data video.
                </div>
            </div>
        @endforelse
    </div>

    @if($video->hasPages())
        <div class="card shadow-sm mt-4">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="text-muted small">
                    Menampilkan {{ $video->firstItem() }} sampai {{ $video->lastItem() }}
                    dari {{ $video->total() }} data
                </div>

                <div>
                    {{ $video->links('vendor.pagination.bootstrap-5-custom') }}
                </div>
            </div>
        </div>
    @endif
@endsection