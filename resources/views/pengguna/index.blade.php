@extends('layouts.app')

@section('title', 'Kelola Pengguna - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-people me-2 text-danger"></i>
                Kelola Pengguna
            </h3>
            <p class="page-subtitle mb-0">
                Kelola akun pengguna sistem berdasarkan role masing-masing.
            </p>
        </div>

        <div class="mobile-full-button">
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
            </a>
        </div>
    </div>

    <div class="d-md-none mb-3">
        <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterPengguna">
            <i class="bi bi-funnel me-1"></i> Filter & Pencarian

            @if(request('search') || request('role') || request('status') || request('sort') || request('per_page'))
                <span class="badge bg-danger ms-1">Aktif</span>
            @endif
        </button>
    </div>

    <div class="collapse d-md-block" id="filterPengguna">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('pengguna.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Cari Pengguna</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="Cari nama, email, atau no HP..."
                            >
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="">Semua Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id_role }}" {{ request('role') == $role->id_role ? 'selected' : '' }}>
                                        {{ $role->nama_role }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="tidak aktif" {{ request('status') == 'tidak aktif' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>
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
                                <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>
                                    Nama A-Z
                                </option>
                                <option value="nama_za" {{ request('sort') == 'nama_za' ? 'selected' : '' }}>
                                    Nama Z-A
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

                    @if(request('search') || request('role') || request('status') || request('sort') || request('per_page'))
                        <div class="mt-3">
                            <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary btn-sm">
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
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>No HP</th>
                            <th>Status</th>
                            <th style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengguna as $index => $user)
                            <tr>
                                <td>{{ $pengguna->firstItem() + $index }}</td>
                                <td>
                                    <strong>{{ $user->nama }}</strong>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->nama_role ?? '-' }}</td>
                                <td>{{ $user->no_hp ?? '-' }}</td>
                                <td>
                                    @if($user->status_akun === 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('pengguna.edit', $user->id_user) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>

                                        @if($user->status_akun === 'aktif')
                                            @if($user->id_user == session('id_user'))
                                                <span class="badge bg-light text-dark border">Akun Anda</span>
                                            @elseif($user->role->nama_role === 'Pengurus Sekretariat' && $jumlahAdminAktif <= 1)
                                                <span class="badge bg-warning text-dark border" title="Tidak dapat dinonaktifkan karena satu-satunya Pengurus Sekretariat aktif">
                                                    <i class="bi bi-shield-lock me-1"></i> Admin Terakhir
                                                </span>
                                            @else
                                                <form action="{{ route('pengguna.nonaktifkan', $user->id_user) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="button" class="btn btn-sm btn-danger" data-confirm="Nonaktifkan akun pengguna ini?">
                                                        <i class="bi bi-person-x me-1"></i> Nonaktifkan
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Sudah nonaktif</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data pengguna.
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
        @forelse($pengguna as $user)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h5 class="mb-1">{{ $user->nama }}</h5>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </div>

                        @if($user->status_akun === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </div>

                    <div class="small text-muted mb-3">
                        <div>
                            <i class="bi bi-person-badge me-1"></i>
                            {{ $user->role->nama_role ?? '-' }}
                        </div>
                        <div>
                            <i class="bi bi-telephone me-1"></i>
                            {{ $user->no_hp ?? '-' }}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('pengguna.edit', $user->id_user) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>

                        @if($user->status_akun === 'aktif')
                            @if($user->id_user == session('id_user'))
                                <span class="badge bg-light text-dark border">Akun Anda</span>
                            @elseif($user->role->nama_role === 'Pengurus Sekretariat' && $jumlahAdminAktif <= 1)
                                <span class="badge bg-warning text-dark border" title="Tidak dapat dinonaktifkan karena satu-satunya Pengurus Sekretariat aktif">
                                    <i class="bi bi-shield-lock me-1"></i> Admin Terakhir
                                </span>
                            @else
                                <form action="{{ route('pengguna.nonaktifkan', $user->id_user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" class="btn btn-sm btn-danger" data-confirm="Nonaktifkan akun pengguna ini?">
                                        <i class="bi bi-person-x me-1"></i> Nonaktifkan
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="badge bg-secondary">Sudah nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    Belum ada data pengguna.
                </div>
            </div>
        @endforelse
    </div>

    @if($pengguna->hasPages())
        <div class="card shadow-sm mt-4">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="text-muted small">
                    Menampilkan {{ $pengguna->firstItem() }} sampai {{ $pengguna->lastItem() }}
                    dari {{ $pengguna->total() }} data
                </div>

                <div>
                    {{ $pengguna->links('vendor.pagination.bootstrap-5-custom') }}
                </div>
            </div>
        </div>
    @endif
@endsection