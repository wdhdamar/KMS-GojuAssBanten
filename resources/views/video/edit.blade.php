@extends('layouts.app')

@section('title', 'Edit Video - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square me-2 text-danger"></i>
                Edit Video Pengetahuan
            </h3>
            <p class="page-subtitle mb-0">
                Perbarui data video pengetahuan yang sudah diunggah.
            </p>
        </div>

        <a href="{{ route('video.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('video.update', $video->id_video) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kategori Video</label>
                    <select name="id_kategori_video" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriVideo as $kategori)
                            <option value="{{ $kategori->id_kategori_video }}" {{ old('id_kategori_video', $video->id_kategori_video) == $kategori->id_kategori_video ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Video</label>
                    <input type="text" name="judul_video" class="form-control" value="{{ old('judul_video', $video->judul_video) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $video->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe Video</label>
                    <select name="tipe_video" class="form-select" required>
                        <option value="file" {{ old('tipe_video', $video->tipe_video) == 'file' ? 'selected' : '' }}>
                            Upload File MP4
                        </option>
                        <option value="tautan" {{ old('tipe_video', $video->tipe_video) == 'tautan' ? 'selected' : '' }}>
                            Tautan Video
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">File Video Baru</label>
                    <input type="file" name="file_video" class="form-control" accept="video/mp4">
                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti file video. Maksimal 50 MB.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tautan Video</label>
                    <input type="url" name="tautan_video" class="form-control" value="{{ old('tautan_video', $video->tautan_video) }}" placeholder="https://contoh.com/video">
                    <div class="form-text">
                        Isi jika tipe video adalah Tautan Video.
                    </div>
                </div>

                <div class="alert alert-info">
                    <div><strong>Tipe saat ini:</strong> {{ ucfirst($video->tipe_video) }}</div>
                    <div><strong>File saat ini:</strong> {{ $video->file_video ?? '-' }}</div>
                    <div><strong>Tautan saat ini:</strong> {{ $video->tautan_video ?? '-' }}</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection