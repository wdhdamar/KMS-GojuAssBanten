@extends('layouts.app')

@section('title', 'Edit Dokumen - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Edit Dokumen Pengetahuan</h3>
            <p class="text-muted mb-0">Perbarui data dokumen pengetahuan.</p>
        </div>

        <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('dokumen.update', $dokumen->id_dokumen) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kategori Dokumen</label>
                    <select name="id_kategori_dokumen" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriDokumen as $kategori)
                            <option value="{{ $kategori->id_kategori_dokumen }}" {{ old('id_kategori_dokumen', $dokumen->id_kategori_dokumen) == $kategori->id_kategori_dokumen ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Dokumen</label>
                    <input type="text" name="judul_dokumen" class="form-control" value="{{ old('judul_dokumen', $dokumen->judul_dokumen) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">File Dokumen Baru</label>
                    <input type="file" name="file_dokumen" class="form-control" accept="application/pdf">
                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti file. Format: PDF. Maksimal 10 MB.
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>File saat ini:</strong> {{ $dokumen->file_dokumen }}
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection