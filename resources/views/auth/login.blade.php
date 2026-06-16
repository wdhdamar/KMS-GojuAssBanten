<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KMS Goju Ass Banten</title>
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
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(17, 17, 17, 0.92), rgba(127, 16, 16, 0.90)),
                var(--goju-soft);
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.22);
        }

        .logo-login {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            background: white;
            padding: 6px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
        }

        .btn-primary {
            background-color: var(--goju-red);
            border-color: var(--goju-red);
        }

        .btn-primary:hover {
            background-color: var(--goju-red-dark);
            border-color: var(--goju-red-dark);
        }

        .login-header {
            background: linear-gradient(90deg, #111 0%, #7f1010 100%);
            color: white;
            padding: 24px 24px 18px;
            text-align: center;
        }

        .login-body {
            padding: 28px;
            background: white;
        }
    </style>
</head>

<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="card login-card">
            <div class="login-header">
                <img src="{{ asset('images/logo-goju.png') }}"
                     alt="Logo Goju Ass"
                     class="logo-login mb-3">

                <h4 class="mb-1">KMS Goju Ass Banten</h4>
                <p class="mb-0 opacity-75">Knowledge Management System</p>
            </div>

            <div class="login-body">
                <div class="text-center mb-4">
                    <h5 class="mb-1">Masuk ke Sistem</h5>
                    <p class="text-muted mb-0">Gunakan akun yang telah terdaftar.</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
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

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>