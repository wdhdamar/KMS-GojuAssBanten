<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KMS Goju Ass Banten')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-goju.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
        :root {
            --goju-red: #b71c1c;
            --goju-red-dark: #8f1515;
            --goju-dark: #171717;
            --goju-soft: #f4f6f9;
        }

        body {
            background: var(--goju-soft);
        }

        .navbar-goju {
            background: linear-gradient(90deg, #111 0%, #7f1010 100%);
        }

        .logo-app {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 50%;
            background: white;
            padding: 3px;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .card.shadow-sm {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07) !important;
        }

        .btn-primary {
            background-color: var(--goju-red);
            border-color: var(--goju-red);
        }

        .btn-primary:hover {
            background-color: var(--goju-red-dark);
            border-color: var(--goju-red-dark);
        }

        .page-title {
            font-weight: 700;
            color: #212529;
        }

        .page-subtitle {
            color: #6c757d;
        }

        .table thead th {
            white-space: nowrap;
            vertical-align: middle;
        }

        .badge-verified {
            background-color: #198754;
        }

        .navbar-user-info {
            max-width: 220px;
            min-width: 160px;
        }

        .navbar-user-name {
            display: block;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .navbar-user-role {
            display: block;
            font-size: 12px;
            opacity: 0.85;
        }
        @media (max-width: 991.98px) {
            .navbar-user-area {
                border-top: 1px solid rgba(255, 255, 255, 0.2);
                padding-top: 12px;
                margin-top: 12px;
            }

            .navbar-user-info {
                max-width: 100%;
                min-width: 0;
            }

            .navbar-user-name {
                max-width: 100%;
            }

            .navbar-user-area form {
                width: 100%;
            }

            .navbar-user-area .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .navbar .nav-link {
            border-radius: 8px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .navbar .nav-link.active,
        .navbar .dropdown-toggle.active {
            background-color: rgba(255, 255, 255, 0.18);
            color: #fff !important;
            font-weight: 600;
        }

        .dropdown-item.active {
            background-color: var(--goju-red);
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: var(--goju-red);
            border-color: #dee2e6;
            border-radius: 8px;
            margin: 0 3px;
            font-size: 14px;
        }

        .pagination .page-link:hover {
            color: #fff;
            background-color: var(--goju-red);
            border-color: var(--goju-red);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--goju-red);
            border-color: var(--goju-red);
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        @media (max-width: 767.98px) {
            .mobile-full-button {
                width: 100%;
            }

            .mobile-full-button .btn {
                width: 100%;
            }
        }

        .nav-pills .nav-link {
            color: var(--goju-red);
            border-radius: 10px;
        }

        .nav-pills .nav-link.active {
            background-color: var(--goju-red);
            color: #fff;
        }

        .verifikasi-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 26px;
            padding: 0 8px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            margin-left: 6px;
        }

        .nav-pills .nav-link .verifikasi-count-badge {
            background-color: var(--goju-red);
            color: #fff;
        }

        .nav-pills .nav-link.active .verifikasi-count-badge {
            background-color: #fff;
            color: var(--goju-red);
        }

        @media (max-width: 767.98px) {
            .verifikasi-tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                overflow-y: hidden;
                white-space: nowrap;
                padding-bottom: 6px;
                -webkit-overflow-scrolling: touch;
            }

            .verifikasi-tabs .nav-item {
                flex: 0 0 auto;
            }

            .verifikasi-tabs::-webkit-scrollbar {
                height: 4px;
            }

            .verifikasi-tabs::-webkit-scrollbar-thumb {
                background-color: rgba(183, 28, 28, 0.35);
                border-radius: 999px;
            }
        }

        .floating-comment-btn {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1030;
            border-radius: 999px;
            padding: 10px 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        }

        @media (max-width: 767.98px) {
            .floating-comment-btn {
                right: 16px;
                bottom: 16px;
                width: calc(100% - 32px);
                text-align: center;
                border-radius: 12px;
            }
        }

        html {
            scroll-behavior: smooth;
        }

        #formTanggapan {
            scroll-margin-top: 90px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark navbar-goju shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo-goju.png') }}" 
                alt="Logo Goju Ass" 
                class="logo-app">
            <span>KMS Goju Ass Banten</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            @if(session()->has('id_user'))
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ route('profil.show') }}">
                            <i class="bi bi-person-circle me-1"></i> Profil
                        </a>
                    </li>

                    @if(session('nama_role') === 'Pengurus Sekretariat')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}">
                                <i class="bi bi-people me-1"></i> Pengguna
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('kategori-dokumen.*') || request()->routeIs('kategori-video.*') || request()->routeIs('kategori-forum.*') ? 'active' : '' }}"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">
                                <i class="bi bi-folder2-open me-1"></i> Kategori
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('kategori-dokumen.*') ? 'active' : '' }}" href="{{ route('kategori-dokumen.index') }}">
                                        Kategori Dokumen
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('kategori-video.*') ? 'active' : '' }}" href="{{ route('kategori-video.index') }}">
                                        Kategori Video
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('kategori-forum.*') ? 'active' : '' }}" href="{{ route('kategori-forum.index') }}">
                                        Kategori Forum
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}" href="{{ route('dokumen.index') }}">
                            <i class="bi bi-file-earmark-text me-1"></i> Dokumen
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('video.*') || request()->routeIs('partisi-video.*') ? 'active' : '' }}" href="{{ route('video.index') }}">
                            <i class="bi bi-play-circle me-1"></i> Video
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('forum-diskusi.*') || request()->routeIs('tanggapan-diskusi.*') ? 'active' : '' }}" href="{{ route('forum-diskusi.index') }}">
                            <i class="bi bi-chat-dots me-1"></i> Forum
                        </a>
                    </li>

                    @if(session('nama_role') === 'Dewan Guru')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('verifikasi.*') ? 'active' : '' }}" href="{{ route('verifikasi.index') }}">
                                <i class="bi bi-patch-check me-1"></i> Verifikasi
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="navbar-user-area d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <div class="text-white small navbar-user-info" title="{{ session('nama') }} - {{ session('nama_role') }}">
                        <span class="navbar-user-name">
                            {{ session('nama') }}
                        </span>
                        <span class="navbar-user-role">
                            {{ session('nama_role') }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmActionModalLabel">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Konfirmasi Aksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <p class="mb-0" id="confirmActionMessage">
                    Apakah Anda yakin ingin melanjutkan aksi ini?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button" class="btn btn-danger" id="confirmActionButton">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let selectedForm = null;

        const modalElement = document.getElementById('confirmActionModal');
        const confirmMessage = document.getElementById('confirmActionMessage');
        const confirmButton = document.getElementById('confirmActionButton');

        if (!modalElement || !confirmMessage || !confirmButton) {
            return;
        }

        const confirmModal = new bootstrap.Modal(modalElement);

        document.querySelectorAll('[data-confirm]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                selectedForm = button.closest('form');

                const message = button.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan aksi ini?';
                confirmMessage.textContent = message;

                confirmModal.show();
            });
        });

        confirmButton.addEventListener('click', function () {
            if (selectedForm) {
                selectedForm.submit();
            }
        });

        function sanitizePhoneInput(value) {
            if (!value) {
                return '';
            }

            let result = '';

            for (let i = 0; i < value.length; i++) {
                const char = value[i];

                if (char >= '0' && char <= '9') {
                    result += char;
                } else if (char === '+' && result.length === 0) {
                    result += char;
                }
            }

            return result;
        }

        document.querySelectorAll('[data-phone-input]').forEach(function (input) {
            input.addEventListener('input', function () {
                const sanitized = sanitizePhoneInput(input.value);

                if (input.value !== sanitized) {
                    input.value = sanitized;
                }
            });

            input.addEventListener('paste', function (event) {
                event.preventDefault();

                const pasted = (event.clipboardData || window.clipboardData).getData('text');
                const sanitized = sanitizePhoneInput(pasted);
                const start = input.selectionStart ?? input.value.length;
                const end = input.selectionEnd ?? input.value.length;
                const nextValue = sanitizePhoneInput(
                    input.value.slice(0, start) + sanitized + input.value.slice(end)
                );

                input.value = nextValue.slice(0, input.maxLength > 0 ? input.maxLength : nextValue.length);
                input.dispatchEvent(new Event('input'));
            });

            input.addEventListener('keydown', function (event) {
                const allowedKeys = [
                    'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                    'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                    'Home', 'End'
                ];

                if (allowedKeys.includes(event.key) || event.ctrlKey || event.metaKey) {
                    return;
                }

                const char = event.key;

                if (char >= '0' && char <= '9') {
                    return;
                }

                if (char === '+' && input.selectionStart === 0 && !input.value.includes('+')) {
                    return;
                }

                event.preventDefault();
            });
        });
    });
</script>

@stack('scripts')
</body>
</html>