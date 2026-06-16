@extends('layouts.app')

@section('title', 'Detail Forum Diskusi - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-chat-dots me-2 text-danger"></i>
                Detail Forum Diskusi
            </h3>
            <p class="page-subtitle mb-0">
                Baca topik dan berikan tanggapan pada diskusi.
            </p>
        </div>

        <a href="{{ route('forum-diskusi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h4 class="mb-2">{{ $forum->judul_topik }}</h4>

                    <div class="text-muted small mb-3">
                        <i class="bi bi-folder me-1"></i>
                        {{ $forum->kategori->nama_kategori ?? '-' }}

                        <span class="mx-2">•</span>

                        <i class="bi bi-person me-1"></i>
                        {{ $forum->user->nama ?? '-' }}

                        <span class="mx-2">•</span>

                        <i class="bi bi-calendar me-1"></i>
                        {{ $forum->created_at }}
                    </div>
                </div>

                @if($forum->id_user == session('id_user'))
                    <div class="d-flex flex-wrap gap-1 align-self-start">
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
                    </div>
                @endif
            </div>

            <hr>

            <p class="mb-0">{{ $forum->isi_topik }}</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong>
                <i class="bi bi-reply me-1"></i>
                Tanggapan Diskusi
            </strong>
        </div>

        <div class="card-body">
            @forelse($forum->tanggapanDiskusi as $tanggapan)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-2">
                        <div>
                            <strong>{{ $tanggapan->user->nama ?? '-' }}</strong>
                            <div class="small text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $tanggapan->created_at }}
                            </div>
                        </div>

                        @if($tanggapan->id_user == session('id_user'))
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a href="{{ route('tanggapan-diskusi.edit', [$forum->id_forum, $tanggapan->id_tanggapan]) }}"
                                class="btn btn-sm btn-warning d-inline-flex align-items-center">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>

                                <form action="{{ route('tanggapan-diskusi.destroy', [$forum->id_forum, $tanggapan->id_tanggapan]) }}"
                                    method="POST"
                                    class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="btn btn-sm btn-danger d-inline-flex align-items-center"
                                            data-confirm="Hapus tanggapan ini?">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <p class="mb-2">{{ $tanggapan->isi_tanggapan }}</p>

                    @if($tanggapan->status_verifikasi === 'terverifikasi')
                        <div class="alert alert-success py-2 mb-2">
                            <strong>
                                <i class="bi bi-patch-check-fill me-1"></i>
                                Terverifikasi oleh Dewan Guru
                            </strong>

                            @php
                                $verifikasiTerakhir = $tanggapan->verifikasi->last();
                            @endphp

                            @if($verifikasiTerakhir && $verifikasiTerakhir->catatan)
                                <div class="mt-1">
                                    <strong>Catatan Verifikasi:</strong>
                                    {{ $verifikasiTerakhir->catatan }}
                                </div>
                            @endif
                        </div>

                        @if(session('nama_role') === 'Dewan Guru')
                            <form action="{{ route('verifikasi.tanggapan.batalkan', $tanggapan->id_tanggapan) }}" method="POST">
                                @csrf
                                <button type="button" class="btn btn-outline-danger btn-sm" data-confirm="Batalkan label verifikasi tanggapan ini?">
                                    <i class="bi bi-x-circle me-1"></i> Batalkan Verifikasi
                                </button>
                            </form>
                        @endif
                    @else
                        @if(session('nama_role') === 'Dewan Guru')
                            <div class="card border-success mt-3">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-patch-check me-1"></i>
                                        Verifikasi Tanggapan
                                    </h6>

                                    <form action="{{ route('verifikasi.tanggapan', $tanggapan->id_tanggapan) }}" method="POST">
                                        @csrf

                                        <div class="mb-2">
                                            <label class="form-label">Catatan Verifikasi</label>
                                            <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan opsional"></textarea>
                                        </div>

                                        <button type="button" class="btn btn-success btn-sm" data-confirm="Beri label terverifikasi pada tanggapan ini?">
                                            <i class="bi bi-patch-check-fill me-1"></i>
                                            Beri Label Terverifikasi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">
                    Belum ada tanggapan.
                </p>
            @endforelse
        </div>
    </div>

    <div class="card shadow-sm" id="formTanggapan">
        <div class="card-header bg-white">
            <strong>
                <i class="bi bi-send me-1"></i>
                Tambah Tanggapan
            </strong>
        </div>

        <div class="card-body">
            <form action="{{ route('tanggapan-diskusi.store', $forum->id_forum) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Isi Tanggapan</label>
                    <textarea name="isi_tanggapan" rows="4" class="form-control" required>{{ old('isi_tanggapan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i> Kirim Tanggapan
                </button>
            </form>
        </div>
    </div>

    <a href="#formTanggapan" class="btn btn-primary floating-comment-btn">
        <i class="bi bi-chat-dots me-1"></i>
        Tanggapi
    </a>
@endsection