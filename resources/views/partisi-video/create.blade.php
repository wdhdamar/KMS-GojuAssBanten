@extends('layouts.app')

@section('title', 'Tambah Partisi Video - KMS Goju Ass Banten')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-plus-circle me-2 text-danger"></i>
                Tambah Partisi Video
            </h3>
            <p class="page-subtitle mb-0">
                Tambahkan penanda waktu untuk materi pada video.
            </p>
        </div>

        <a href="{{ route('partisi-video.index', $video->id_video) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-1">{{ $video->judul_video }}</h5>
            <p class="text-muted mb-0">
                Gunakan format waktu <strong>HH:MM:SS</strong>, contoh: 00:00:05.
            </p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form id="formPartisiVideo" action="{{ route('partisi-video.store', $video->id_video) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Partisi</label>
                    <input type="text" name="judul_partisi" class="form-control" value="{{ old('judul_partisi') }}" required>
                </div>

                <input type="hidden" name="waktu_mulai" id="waktu_mulai" value="00:00:00">
                <input type="hidden" name="waktu_selesai" id="waktu_selesai" value="00:00:01">

                <div class="mb-3">
                    <label class="form-label">Waktu Mulai</label>
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="mulai_jam">-</button>
                                <input type="number" id="mulai_jam" class="form-control text-center" value="0" min="0" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="mulai_jam">+</button>
                            </div>
                            <div class="form-text text-center">Jam</div>
                        </div>

                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="mulai_menit">-</button>
                                <input type="number" id="mulai_menit" class="form-control text-center" value="0" min="0" max="59" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="mulai_menit">+</button>
                            </div>
                            <div class="form-text text-center">Menit</div>
                        </div>

                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="mulai_detik">-</button>
                                <input type="number" id="mulai_detik" class="form-control text-center" value="0" min="0" max="59" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="mulai_detik">+</button>
                            </div>
                            <div class="form-text text-center">Detik</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu Selesai</label>
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="selesai_jam">-</button>
                                <input type="number" id="selesai_jam" class="form-control text-center" value="0" min="0" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="selesai_jam">+</button>
                            </div>
                            <div class="form-text text-center">Jam</div>
                        </div>

                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="selesai_menit">-</button>
                                <input type="number" id="selesai_menit" class="form-control text-center" value="0" min="0" max="59" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="selesai_menit">+</button>
                            </div>
                            <div class="form-text text-center">Menit</div>
                        </div>

                        <div class="col-4">
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-minus" data-target="selesai_detik">-</button>
                                <input type="number" id="selesai_detik" class="form-control text-center" value="0" min="0" max="59" required>
                                <button type="button" class="btn btn-outline-secondary btn-plus" data-target="selesai_detik">+</button>
                            </div>
                            <div class="form-text text-center">Detik</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Urutan</label>
                    <div class="input-group" style="max-width: 220px;">
                        <button type="button" class="btn btn-outline-secondary btn-minus" data-target="urutan">-</button>
                        <input type="number" name="urutan" id="urutan" class="form-control text-center" value="{{ old('urutan', 1) }}" min="1" required>
                        <button type="button" class="btn btn-outline-secondary btn-plus" data-target="urutan">+</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function formatWaktu(jam, menit, detik) {
            jam = String(parseInt(jam || 0)).padStart(2, '0');
            menit = String(parseInt(menit || 0)).padStart(2, '0');
            detik = String(parseInt(detik || 0)).padStart(2, '0');

            return jam + ':' + menit + ':' + detik;
        }

        function setWaktuPartisi() {
            const mulaiJam = document.getElementById('mulai_jam').value;
            const mulaiMenit = document.getElementById('mulai_menit').value;
            const mulaiDetik = document.getElementById('mulai_detik').value;

            const selesaiJam = document.getElementById('selesai_jam').value;
            const selesaiMenit = document.getElementById('selesai_menit').value;
            const selesaiDetik = document.getElementById('selesai_detik').value;

            document.getElementById('waktu_mulai').value = formatWaktu(mulaiJam, mulaiMenit, mulaiDetik);
            document.getElementById('waktu_selesai').value = formatWaktu(selesaiJam, selesaiMenit, selesaiDetik);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formPartisiVideo');

            if (!form) {
                return;
            }

            form.addEventListener('submit', function () {
                setWaktuPartisi();
            });

            ['mulai_jam', 'mulai_menit', 'mulai_detik', 'selesai_jam', 'selesai_menit', 'selesai_detik'].forEach(function (id) {
                const input = document.getElementById(id);

                if (input) {
                    input.addEventListener('input', setWaktuPartisi);
                }
            });

            setWaktuPartisi();

            document.querySelectorAll('.btn-plus').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-target');
                    const input = document.getElementById(targetId);

                    if (!input) return;

                    const max = input.getAttribute('max') ? parseInt(input.getAttribute('max')) : null;
                    let value = parseInt(input.value || 0);

                    value++;

                    if (max !== null && value > max) {
                        value = max;
                    }

                    input.value = value;
                    setWaktuPartisi();
                });
            });

            document.querySelectorAll('.btn-minus').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-target');
                    const input = document.getElementById(targetId);

                    if (!input) return;

                    const min = input.getAttribute('min') ? parseInt(input.getAttribute('min')) : 0;
                    let value = parseInt(input.value || 0);

                    value--;

                    if (value < min) {
                        value = min;
                    }

                    input.value = value;
                    setWaktuPartisi();
                });
            });
        });
    </script>
@endpush