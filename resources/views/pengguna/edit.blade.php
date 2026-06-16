@extends('layouts.app')

@section('title', 'Edit Pengguna - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square me-2 text-danger"></i>
                Edit Pengguna
            </h3>
            <p class="page-subtitle mb-0">
                Perbarui data akun pengguna.
            </p>
        </div>

        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pengguna.update', $user->id_user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="id_role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id_role }}" {{ old('id_role', $user->id_role) == $role->id_role ? 'selected' : '' }}>
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control">
                    <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
                </div>

                @include('partials.phone-input', ['value' => old('no_hp', $user->no_hp)])

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="4" class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Akun</label>
                    <select name="status_akun" class="form-select" required>
                        <option value="aktif" {{ old('status_akun', $user->status_akun) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak aktif" {{ old('status_akun', $user->status_akun) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>

                    @if($user->id_user == session('id_user'))
                        <div class="form-text text-danger">
                            Anda sedang mengedit akun sendiri. Hindari menonaktifkan akun sendiri.
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection