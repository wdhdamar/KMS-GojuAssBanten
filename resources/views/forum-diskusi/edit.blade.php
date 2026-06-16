@extends('layouts.app')

@section('title', 'Edit Topik Diskusi - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square me-2 text-danger"></i>
                Edit Topik Diskusi
            </h3>
            <p class="page-subtitle mb-0">
                Perbarui topik diskusi yang telah dibuat.
            </p>
        </div>

        <a href="{{ route('forum-diskusi.show', $forum->id_forum) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('forum-diskusi.update', $forum->id_forum) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kategori Forum</label>
                    <select name="id_kategori_forum" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriForum as $kategori)
                            <option value="{{ $kategori->id_kategori_forum }}" {{ old('id_kategori_forum', $forum->id_kategori_forum) == $kategori->id_kategori_forum ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Topik</label>
                    <input type="text" name="judul_topik" class="form-control" value="{{ old('judul_topik', $forum->judul_topik) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Topik</label>
                    <textarea name="isi_topik" rows="6" class="form-control" required>{{ old('isi_topik', $forum->isi_topik) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection