@extends('layouts.app')

@section('title', 'Detail Dokumen - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Detail Dokumen Pengetahuan</h3>
            <p class="text-muted mb-0">Informasi detail dokumen yang tersimpan dalam sistem.</p>
        </div>

        <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">{{ $dokumen->judul_dokumen }}</h4>

            @if($dokumen->status_verifikasi === 'terverifikasi')
                <div class="alert alert-success">
                    <strong>✔ Terverifikasi oleh Dewan Guru</strong>

                    @php
                        $verifikasiTerakhir = $dokumen->verifikasi->last();
                    @endphp

                    @if($verifikasiTerakhir && $verifikasiTerakhir->catatan)
                        <div class="mt-2">
                            <strong>Catatan Verifikasi:</strong><br>
                            {{ $verifikasiTerakhir->catatan }}
                        </div>
                    @endif
                </div>

                @if(session('nama_role') === 'Dewan Guru')
                    <form action="{{ route('verifikasi.dokumen.batalkan', $dokumen->id_dokumen) }}" method="POST" class="mb-3">
                        @csrf
                        <button type="button" class="btn btn-outline-danger btn-sm" data-confirm="Batalkan label verifikasi dokumen ini?">
                            Batalkan Verifikasi
                        </button>
                    </form>
                @endif
            @else
                @if(session('nama_role') === 'Dewan Guru')
                    <div class="card border-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Verifikasi Dokumen</h5>

                            <form action="{{ route('verifikasi.dokumen', $dokumen->id_dokumen) }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Catatan Verifikasi</label>
                                    <textarea name="catatan" rows="3" class="form-control" placeholder="Catatan opsional"></textarea>
                                </div>

                                <button type="button" class="btn btn-success" data-confirm="Beri label terverifikasi pada dokumen ini?">
                                    Beri Label Terverifikasi
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endif

            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Kategori:</strong></p>
                    <p>{{ $dokumen->kategori->nama_kategori ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <p class="mb-1"><strong>Pengunggah:</strong></p>
                    <p>{{ $dokumen->user->nama ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <p class="mb-1"><strong>Tipe File:</strong></p>
                    <p>
                        <span class="badge bg-secondary">
                            {{ strtoupper($dokumen->tipe_file) }}
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="mb-1"><strong>Ukuran File:</strong></p>
                    <p>{{ number_format($dokumen->ukuran_file / 1024, 2) }} KB</p>
                </div>

                <div class="col-md-6">
                    <p class="mb-1"><strong>Tanggal Upload:</strong></p>
                    <p>{{ $dokumen->created_at }}</p>
                </div>
            </div>

            <div class="mb-3">
                <p class="mb-1"><strong>Deskripsi:</strong></p>
                <p>{{ $dokumen->deskripsi ?? '-' }}</p>
            </div>

            <hr>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ asset('storage/' . $dokumen->file_dokumen) }}" target="_blank" class="btn btn-info">
                    Lihat File
                </a>

                <a href="{{ route('dokumen.download', $dokumen->id_dokumen) }}" class="btn btn-success">
                    Unduh Dokumen
                </a>

                @if($dokumen->id_user == session('id_user'))
                    <a href="{{ route('dokumen.edit', $dokumen->id_dokumen) }}" class="btn btn-warning">
                        Edit Dokumen
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection