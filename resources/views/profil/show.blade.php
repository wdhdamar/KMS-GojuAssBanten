@extends('layouts.app')

@section('title', 'Profil Pengguna - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-person-circle me-2 text-danger"></i>
                Profil Pengguna
            </h3>
            <p class="page-subtitle mb-0">
                Informasi akun pengguna yang sedang login.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('profil.edit') }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit Profil
            </a>

            <a href="{{ route('profil.password.edit') }}" class="btn btn-primary">
                <i class="bi bi-key me-1"></i> Ubah Password
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 mb-4">
                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                     style="width: 72px; height: 72px; font-size: 28px; font-weight: bold;">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>

                <div>
                    <h4 class="mb-1">{{ $user->nama }}</h4>
                    <div class="text-muted">
                        {{ $user->role->nama_role ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-envelope me-1"></i> Email
                        </div>
                        <strong>{{ $user->email }}</strong>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-telephone me-1"></i> No HP
                        </div>
                        <strong>{{ $user->no_hp ?? '-' }}</strong>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-person-badge me-1"></i> Role
                        </div>
                        <strong>{{ $user->role->nama_role ?? '-' }}</strong>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-toggle-on me-1"></i> Status Akun
                        </div>

                        @if($user->status_akun === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <div class="border rounded p-3">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-geo-alt me-1"></i> Alamat
                        </div>
                        <strong>{{ $user->alamat ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection