@extends('layouts.app')

@section('title', 'Forum Diskusi - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-chat-dots me-2 text-danger"></i>
                Forum Diskusi
            </h3>
            <p class="page-subtitle mb-0">
                Ruang diskusi untuk berbagi pertanyaan, pengalaman, dan pengetahuan.
            </p>
        </div>

        <div class="mobile-full-button">
            <a href="{{ route('forum-diskusi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Topik
            </a>
        </div>
    </div>

    <div class="d-md-none mb-3">
        <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterForum">
            <i class="bi bi-funnel me-1"></i> Filter & Pencarian

            @if(request('search') || request('kategori') || request('sort') || request('per_page'))
                <span class="badge bg-danger ms-1">Aktif</span>
            @endif
        </button>
    </div>
    
    <div class="collapse d-md-block" id="filterForum">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('forum-diskusi.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Cari Forum</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="Cari judul atau isi topik..."
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoriForum as $kategori)
                                    <option value="{{ $kategori->id_kategori_forum }}" {{ request('kategori') == $kategori->id_kategori_forum ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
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

                        <div class="col-md-1">
                            <label class="form-label">Tampil</label>
                            <select name="per_page" class="form-select">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>

                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    @if(request('search') || request('kategori') || request('sort') || request('per_page'))
                        <div class="mt-3">
                            <a href="{{ route('forum-diskusi.index') }}" class="btn btn-outline-secondary btn-sm">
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
                            <th>Judul Topik</th>
                            <th>Kategori</th>
                            <th>Pembuat</th>
                            <th>Tanggal</th>
                            <th style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($forumDiskusi as $index => $forum)
                            <tr>
                                <td>{{ $forumDiskusi->firstItem() + $index }}</td>
                                <td>
                                    <strong>{{ $forum->judul_topik }}</strong>
                                    @if($forum->isi_topik)
                                        <br>
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($forum->isi_topik, 90) }}
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $forum->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $forum->user->nama ?? '-' }}</td>
                                <td>{{ $forum->created_at }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('forum-diskusi.show', $forum->id_forum) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>

                                        @if($forum->id_user == session('id_user'))
                                            <a href="{{ route('forum-diskusi.edit', $forum->id_forum) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>

                                            <form action="{{ route('forum-diskusi.destroy', $forum->id_forum) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus topik diskusi ini?">
                                                    <i class="bi bi-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada topik diskusi.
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
        @forelse($forumDiskusi as $forum)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="mb-1">{{ $forum->judul_topik }}</h5>

                    <div class="text-muted small mb-2">
                        <i class="bi bi-folder me-1"></i>
                        {{ $forum->kategori->nama_kategori ?? '-' }}
                    </div>

                    @if($forum->isi_topik)
                        <p class="small mb-2">
                            {{ \Illuminate\Support\Str::limit($forum->isi_topik, 120) }}
                        </p>
                    @endif

                    <div class="small text-muted mb-3">
                        <div>
                            <i class="bi bi-person me-1"></i>
                            {{ $forum->user->nama ?? '-' }}
                        </div>
                        <div>
                            <i class="bi bi-calendar me-1"></i>
                            {{ $forum->created_at }}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('forum-diskusi.show', $forum->id_forum) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye me-1"></i> Detail
                        </a>

                        @if($forum->id_user == session('id_user'))
                            <a href="{{ route('forum-diskusi.edit', $forum->id_forum) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>

                            <form action="{{ route('forum-diskusi.destroy', $forum->id_forum) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger" data-confirm="Hapus topik diskusi ini?">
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
                    Belum ada topik diskusi.
                </div>
            </div>
        @endforelse
    </div>
    @if($forumDiskusi->hasPages())
        <div class="card shadow-sm mt-4">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="text-muted small">
                    Menampilkan {{ $forumDiskusi->firstItem() }} sampai {{ $forumDiskusi->lastItem() }}
                    dari {{ $forumDiskusi->total() }} data
                </div>

                <div>
                    {{ $forumDiskusi->links('vendor.pagination.bootstrap-5-custom') }}
                </div>
            </div>
        </div>
    @endif
@endsection