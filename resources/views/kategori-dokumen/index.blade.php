@extends('layouts.app')

@section('title', 'Kategori Dokumen - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-folder2-open me-2 text-danger"></i>
                Kategori Dokumen
            </h3>
            <p class="page-subtitle mb-0">
                Kelola kategori yang digunakan untuk mengelompokkan dokumen pengetahuan.
            </p>
        </div>

        <a href="{{ route('kategori-dokumen.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="d-md-none mb-3">
    <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterKategoriDokumen">
        <i class="bi bi-funnel me-1"></i> Pencarian & Urutan

        @if(request('search') || request('sort') || request('per_page'))
            <span class="badge bg-danger ms-1">Aktif</span>
        @endif
    </button>
</div>

<div class="collapse d-md-block" id="filterKategoriDokumen">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kategori-dokumen.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Cari Kategori</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Cari nama kategori atau deskripsi..."
                        >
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
                            <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>
                                Nama A-Z
                            </option>
                            <option value="nama_za" {{ request('sort') == 'nama_za' ? 'selected' : '' }}>
                                Nama Z-A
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
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>

                @if(request('search') || request('sort') || request('per_page'))
                    <div class="mt-3">
                        <a href="{{ route('kategori-dokumen.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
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
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoriDokumen as $index => $kategori)
                            <tr>
                                <td>{{ $kategoriDokumen->firstItem() + $index }}</td>
                                <td>
                                    <strong>{{ $kategori->nama_kategori }}</strong>
                                </td>
                                <td>
                                    {{ $kategori->deskripsi ? \Illuminate\Support\Str::limit($kategori->deskripsi, 100) : '-' }}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('kategori-dokumen.edit', $kategori->id_kategori_dokumen) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('kategori-dokumen.destroy', $kategori->id_kategori_dokumen) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus kategori dokumen ini?">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data kategori dokumen.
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
        @forelse($kategoriDokumen as $kategori)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="mb-1">{{ $kategori->nama_kategori }}</h5>

                    <p class="small text-muted mb-3">
                        {{ $kategori->deskripsi ? \Illuminate\Support\Str::limit($kategori->deskripsi, 120) : 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('kategori-dokumen.edit', $kategori->id_kategori_dokumen) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>

                        <form action="{{ route('kategori-dokumen.destroy', $kategori->id_kategori_dokumen) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus kategori dokumen ini?">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Belum ada data kategori dokumen.
                </div>
            </div>
        @endforelse
    </div>
    @if($kategoriDokumen->hasPages())
        <div class="card shadow-sm mt-4">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="text-muted small">
                    Menampilkan {{ $kategoriDokumen->firstItem() }} sampai {{ $kategoriDokumen->lastItem() }}
                    dari {{ $kategoriDokumen->total() }} data
                </div>

                <div>
                    {{ $kategoriDokumen->links('vendor.pagination.bootstrap-5-custom') }}
                </div>
            </div>
        </div>
    @endif
@endsection