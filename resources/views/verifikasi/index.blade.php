@extends('layouts.app')

@section('title', 'Verifikasi Pengetahuan - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-patch-check me-2 text-danger"></i>
                Verifikasi Pengetahuan
            </h3>
            <p class="page-subtitle mb-0">
                Berikan label terverifikasi pada dokumen, video, dan tanggapan diskusi yang dinilai valid.
            </p>
        </div>
    </div>

    @php
        $activeTab = request('tab', 'dokumen');

        if (request()->has('video_page')) {
            $activeTab = 'video';
        }

        if (request()->has('tanggapan_page')) {
            $activeTab = 'tanggapan';
        }
    @endphp

    <ul class="nav nav-pills verifikasi-tabs mb-3" id="verifikasiTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}"
                    id="dokumen-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#dokumen-tab-pane"
                    type="button"
                    role="tab">
                <i class="bi bi-file-earmark-text me-1"></i>
                Dokumen
                <span class="verifikasi-count-badge">
                    {{ $dokumen->total() }}
                </span>
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'video' ? 'active' : '' }}"
                    id="video-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#video-tab-pane"
                    type="button"
                    role="tab">
                <i class="bi bi-play-circle me-1"></i>
                Video
                <span class="verifikasi-count-badge">
                    {{ $video->total() }}
                </span>
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'tanggapan' ? 'active' : '' }}"
                    id="tanggapan-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#tanggapan-tab-pane"
                    type="button"
                    role="tab">
                <i class="bi bi-chat-left-text me-1"></i>
                Tanggapan
                <span class="verifikasi-count-badge">
                    {{ $tanggapan->total() }}
                </span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="verifikasiTabContent">
        <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen-tab-pane" role="tabpanel" tabindex="0">
            <div class="d-md-none mb-3">
                <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterDokumenVerifikasi">
                    <i class="bi bi-funnel me-1"></i> Filter & Pencarian

                    @if(request('search_dokumen') || request('per_page'))
                        <span class="badge bg-danger ms-1">Aktif</span>
                    @endif
                </button>
            </div>
            <div class="collapse d-md-block" id="filterDokumenVerifikasi">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <form action="{{ route('verifikasi.index') }}" method="GET">
                            <input type="hidden" name="tab" value="dokumen">

                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label">Cari Dokumen</label>
                                    <input
                                        type="text"
                                        name="search_dokumen"
                                        class="form-control"
                                        value="{{ request('search_dokumen') }}"
                                        placeholder="Cari judul, deskripsi, kategori, atau pengunggah..."
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Tampil</label>
                                    <select name="per_page" class="form-select">
                                        <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5</option>
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                </div>

                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i> Cari
                                    </button>
                                </div>
                            </div>

                            @if(request('search_dokumen') || request('per_page'))
                                <div class="mt-3">
                                    <a href="{{ route('verifikasi.index', ['tab' => 'dokumen']) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            {{-- DOKUMEN --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <strong>
                        <i class="bi bi-file-earmark-text me-1 text-danger"></i>
                        Dokumen yang Dapat Diverifikasi
                    </strong>
                </div>

                <div class="card-body p-0 d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Judul Dokumen</th>
                                    <th>Kategori</th>
                                    <th>Pengunggah</th>
                                    <th>Catatan Verifikasi</th>
                                    <th style="width: 220px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dokumen as $index => $item)
                                    <tr>
                                        <td>{{ $dokumen->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $item->judul_dokumen }}</strong>
                                            <br>
                                            <a href="{{ route('dokumen.show', $item->id_dokumen) }}" target="_blank" class="small">
                                                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Detail
                                            </a>
                                        </td>
                                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                        <td>{{ $item->user->nama ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('verifikasi.dokumen', $item->id_dokumen) }}" method="POST">
                                                @csrf
                                                <textarea name="catatan" rows="2" class="form-control form-control-sm" placeholder="Catatan opsional"></textarea>
                                        </td>
                                        <td>
                                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada dokumen ini?">
                                                    <i class="bi bi-patch-check-fill me-1"></i>
                                                    Verifikasi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Tidak ada dokumen yang dapat diverifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-body d-md-none">
                    @forelse($dokumen as $item)
                        <div class="border rounded p-3 mb-3">
                            <h5 class="mb-1">{{ $item->judul_dokumen }}</h5>

                            <div class="small text-muted mb-2">
                                <div>
                                    <i class="bi bi-folder me-1"></i>
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </div>
                                <div>
                                    <i class="bi bi-person me-1"></i>
                                    {{ $item->user->nama ?? '-' }}
                                </div>
                            </div>

                            <a href="{{ route('dokumen.show', $item->id_dokumen) }}" target="_blank" class="btn btn-sm btn-info mb-3">
                                <i class="bi bi-eye me-1"></i> Lihat Detail
                            </a>

                            <form action="{{ route('verifikasi.dokumen', $item->id_dokumen) }}" method="POST">
                                @csrf

                                <div class="mb-2">
                                    <label class="form-label">Catatan Verifikasi</label>
                                    <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan opsional"></textarea>
                                </div>

                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada dokumen ini?">
                                    <i class="bi bi-patch-check-fill me-1"></i>
                                    Verifikasi
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Tidak ada dokumen yang dapat diverifikasi.
                        </p>
                    @endforelse
                </div>
            </div>
            @if($dokumen->hasPages())
                <div class="card shadow-sm mt-3 mb-4">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div class="text-muted small">
                            Dokumen: menampilkan {{ $dokumen->firstItem() }} sampai {{ $dokumen->lastItem() }}
                            dari {{ $dokumen->total() }} data
                        </div>

                        <div>
                            {{ $dokumen->appends(['tab' => 'dokumen'])->links('vendor.pagination.bootstrap-5-custom') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="tab-pane fade {{ $activeTab === 'video' ? 'show active' : '' }}" id="video-tab-pane" role="tabpanel" tabindex="0">
            <div class="d-md-none mb-3">
                <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterVideoVerifikasi">
                    <i class="bi bi-funnel me-1"></i> Filter & Pencarian

                    @if(request('search_video') || request('per_page'))
                        <span class="badge bg-danger ms-1">Aktif</span>
                    @endif
                </button>
            </div>
            <div class="collapse d-md-block" id="filterVideoVerifikasi">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <form action="{{ route('verifikasi.index') }}" method="GET">
                            <input type="hidden" name="tab" value="video">

                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label">Cari Video</label>
                                    <input
                                        type="text"
                                        name="search_video"
                                        class="form-control"
                                        value="{{ request('search_video') }}"
                                        placeholder="Cari judul, deskripsi, kategori, atau pengunggah..."
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Tampil</label>
                                    <select name="per_page" class="form-select">
                                        <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5</option>
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                </div>

                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i> Cari
                                    </button>
                                </div>
                            </div>

                            @if(request('search_video') || request('per_page'))
                                <div class="mt-3">
                                    <a href="{{ route('verifikasi.index', ['tab' => 'video']) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            {{-- VIDEO --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <strong>
                        <i class="bi bi-play-circle me-1 text-danger"></i>
                        Video yang Dapat Diverifikasi
                    </strong>
                </div>

                <div class="card-body p-0 d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Judul Video</th>
                                    <th>Kategori</th>
                                    <th>Pengunggah</th>
                                    <th>Catatan Verifikasi</th>
                                    <th style="width: 220px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($video as $index => $item)
                                    <tr>
                                        <td>{{ $video->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $item->judul_video }}</strong>
                                            <br>
                                            <a href="{{ route('video.show', $item->id_video) }}" target="_blank" class="small">
                                                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Detail
                                            </a>
                                        </td>
                                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                        <td>{{ $item->user->nama ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('verifikasi.video', $item->id_video) }}" method="POST">
                                                @csrf
                                                <textarea name="catatan" rows="2" class="form-control form-control-sm" placeholder="Catatan opsional"></textarea>
                                        </td>
                                        <td>
                                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada video ini?">
                                                    <i class="bi bi-patch-check-fill me-1"></i>
                                                    Verifikasi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Tidak ada video yang dapat diverifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-body d-md-none">
                    @forelse($video as $item)
                        <div class="border rounded p-3 mb-3">
                            <h5 class="mb-1">{{ $item->judul_video }}</h5>

                            <div class="small text-muted mb-2">
                                <div>
                                    <i class="bi bi-folder me-1"></i>
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </div>
                                <div>
                                    <i class="bi bi-person me-1"></i>
                                    {{ $item->user->nama ?? '-' }}
                                </div>
                            </div>

                            <a href="{{ route('video.show', $item->id_video) }}" target="_blank" class="btn btn-sm btn-info mb-3">
                                <i class="bi bi-eye me-1"></i> Lihat Detail
                            </a>

                            <form action="{{ route('verifikasi.video', $item->id_video) }}" method="POST">
                                @csrf

                                <div class="mb-2">
                                    <label class="form-label">Catatan Verifikasi</label>
                                    <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan opsional"></textarea>
                                </div>

                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada video ini?">
                                    <i class="bi bi-patch-check-fill me-1"></i>
                                    Verifikasi
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Tidak ada video yang dapat diverifikasi.
                        </p>
                    @endforelse
                </div>
            </div>
            @if($video->hasPages())
                <div class="card shadow-sm mt-3 mb-4">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div class="text-muted small">
                            Video: menampilkan {{ $video->firstItem() }} sampai {{ $video->lastItem() }}
                            dari {{ $video->total() }} data
                        </div>

                        <div>
                            {{ $video->appends(['tab' => 'video'])->links('vendor.pagination.bootstrap-5-custom') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="tab-pane fade {{ $activeTab === 'tanggapan' ? 'show active' : '' }}" id="tanggapan-tab-pane" role="tabpanel" tabindex="0">
            <div class="d-md-none mb-3">
                <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterTanggapanVerifikasi">
                    <i class="bi bi-funnel me-1"></i> Filter & Pencarian

                    @if(request('search_tanggapan') || request('per_page'))
                        <span class="badge bg-danger ms-1">Aktif</span>
                    @endif
                </button>
            </div>
            <div class="collapse d-md-block" id="filterTanggapanVerifikasi">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <form action="{{ route('verifikasi.index') }}" method="GET">
                            <input type="hidden" name="tab" value="tanggapan">

                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label">Cari Tanggapan</label>
                                    <input
                                        type="text"
                                        name="search_tanggapan"
                                        class="form-control"
                                        value="{{ request('search_tanggapan') }}"
                                        placeholder="Cari isi tanggapan, topik, atau pengirim..."
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Tampil</label>
                                    <select name="per_page" class="form-select">
                                        <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5</option>
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                </div>

                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i> Cari
                                    </button>
                                </div>
                            </div>

                            @if(request('search_tanggapan') || request('per_page'))
                                <div class="mt-3">
                                    <a href="{{ route('verifikasi.index', ['tab' => 'tanggapan']) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            {{-- TANGGAPAN --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>
                        <i class="bi bi-chat-left-text me-1 text-danger"></i>
                        Tanggapan Diskusi yang Dapat Diverifikasi
                    </strong>
                </div>

                <div class="card-body p-0 d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Topik</th>
                                    <th>Tanggapan</th>
                                    <th>Pengirim</th>
                                    <th>Catatan Verifikasi</th>
                                    <th style="width: 220px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tanggapan as $index => $item)
                                    <tr>
                                        <td>{{ $tanggapan->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $item->forum->judul_topik ?? '-' }}</strong>
                                            <br>
                                            @if($item->forum)
                                                <a href="{{ route('forum-diskusi.show', $item->forum->id_forum) }}" target="_blank" class="small">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Forum
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->isi_tanggapan, 100) }}</td>
                                        <td>{{ $item->user->nama ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('verifikasi.tanggapan', $item->id_tanggapan) }}" method="POST">
                                                @csrf
                                                <textarea name="catatan" rows="2" class="form-control form-control-sm" placeholder="Catatan opsional"></textarea>
                                        </td>
                                        <td>
                                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada tanggapan ini?">
                                                    <i class="bi bi-patch-check-fill me-1"></i>
                                                    Verifikasi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Tidak ada tanggapan yang dapat diverifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-body d-md-none">
                    @forelse($tanggapan as $item)
                        <div class="border rounded p-3 mb-3">
                            <h5 class="mb-1">
                                {{ $item->forum->judul_topik ?? '-' }}
                            </h5>

                            <div class="small text-muted mb-2">
                                <i class="bi bi-person me-1"></i>
                                {{ $item->user->nama ?? '-' }}
                            </div>

                            <p class="small mb-2">
                                {{ \Illuminate\Support\Str::limit($item->isi_tanggapan, 140) }}
                            </p>

                            @if($item->forum)
                                <a href="{{ route('forum-diskusi.show', $item->forum->id_forum) }}" target="_blank" class="btn btn-sm btn-info mb-3">
                                    <i class="bi bi-eye me-1"></i> Lihat Forum
                                </a>
                            @endif

                            <form action="{{ route('verifikasi.tanggapan', $item->id_tanggapan) }}" method="POST">
                                @csrf

                                <div class="mb-2">
                                    <label class="form-label">Catatan Verifikasi</label>
                                    <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan opsional"></textarea>
                                </div>

                                <button type="button" class="btn btn-sm btn-success" data-confirm="Beri label terverifikasi pada tanggapan ini?">
                                    <i class="bi bi-patch-check-fill me-1"></i>
                                    Verifikasi
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Tidak ada tanggapan yang dapat diverifikasi.
                        </p>
                    @endforelse
                </div>
            </div>
            @if($tanggapan->hasPages())
                <div class="card shadow-sm mt-3">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div class="text-muted small">
                            Tanggapan: menampilkan {{ $tanggapan->firstItem() }} sampai {{ $tanggapan->lastItem() }}
                            dari {{ $tanggapan->total() }} data
                        </div>

                        <div>
                            {{ $tanggapan->appends(['tab' => 'tanggapan'])->links('vendor.pagination.bootstrap-5-custom') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection