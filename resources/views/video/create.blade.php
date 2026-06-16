@extends('layouts.app')

@section('title', 'Tambah Video - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-plus-circle me-2 text-danger"></i>
                Tambah Video Pengetahuan
            </h3>
            <p class="page-subtitle mb-0">
                Unggah file video MP4 atau tambahkan tautan video pengetahuan.
            </p>
        </div>

        <a href="{{ route('video.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('video.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kategori Video</label>
                    <select name="id_kategori_video" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriVideo as $kategori)
                            <option value="{{ $kategori->id_kategori_video }}" {{ old('id_kategori_video') == $kategori->id_kategori_video ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Video</label>
                    <input type="text" name="judul_video" class="form-control" value="{{ old('judul_video') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe Video</label>
                    <select name="tipe_video" class="form-select" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="file" {{ old('tipe_video') == 'file' ? 'selected' : '' }}>Upload File MP4</option>
                        <option value="tautan" {{ old('tipe_video') == 'tautan' ? 'selected' : '' }}>Tautan Video</option>
                    </select>
                    <div class="form-text">
                        Pilih file jika ingin mengunggah MP4, atau tautan jika video berasal dari sumber eksternal.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">File Video MP4</label>
                    <input type="file" name="file_video" class="form-control" accept="video/mp4">
                    <div class="form-text">
                        Wajib diisi jika tipe video adalah Upload File MP4. Maksimal 50 MB.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tautan Video</label>
                    <input type="url" name="tautan_video" class="form-control" value="{{ old('tautan_video') }}" placeholder="https://contoh.com/video">
                    <div class="form-text">
                        Wajib diisi jika tipe video adalah Tautan Video.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </form>
        </div>
    </div>
@endsection