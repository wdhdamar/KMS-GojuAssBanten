@extends('layouts.app')

@section('title', 'Edit Tanggapan Diskusi - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square me-2 text-danger"></i>
                Edit Tanggapan Diskusi
            </h3>
            <p class="page-subtitle mb-0">
                Perbarui tanggapan pada topik diskusi.
            </p>
        </div>

        <a href="{{ route('forum-diskusi.show', $forum->id_forum) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p class="text-muted mb-1">Topik Diskusi</p>
            <h5 class="mb-0">{{ $forum->judul_topik }}</h5>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('tanggapan-diskusi.update', [$forum->id_forum, $tanggapan->id_tanggapan]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Isi Tanggapan</label>
                    <textarea name="isi_tanggapan" rows="6" class="form-control" required>{{ old('isi_tanggapan', $tanggapan->isi_tanggapan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection