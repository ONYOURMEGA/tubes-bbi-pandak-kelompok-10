<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - BBI Pandak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #fcfaf7;
            color: #3d3630;
        }
        .login-card {
            width: 100%;
            max-width: 380px;
            border: 1px solid #eee8e0;
            border-top: 4px solid #FF933E;
            border-radius: 12px;
        }
        .form-control { padding: .6rem .8rem; }
        .form-control:focus {
            border-color: #FF933E;
            box-shadow: 0 0 0 .2rem #FFE9A9;
        }
        .btn-primary {
            --bs-btn-color: #3d2410;
            --bs-btn-bg: #FF933E;
            --bs-btn-border-color: #FF933E;
            --bs-btn-hover-color: #3d2410;
            --bs-btn-hover-bg: #f5852c;
            --bs-btn-hover-border-color: #f5852c;
            --bs-btn-active-color: #3d2410;
            --bs-btn-active-bg: #e87a22;
            --bs-btn-active-border-color: #e87a22;
            padding: .6rem;
            font-weight: 600;
        }
        .link-orange {
            color: #e87a22;
            font-weight: 600;
            text-decoration: none;
        }
        .link-orange:hover {
            color: #c25e12;
            text-decoration: underline;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card login-card">
        <div class="card-body p-4">
            <h5 class="text-center fw-bold mb-1">BBI Pandak</h5>
            <p class="text-center text-muted small mb-4">
                Sistem Informasi Pencatatan Kegiatan Produksi Benih Ikan
            </p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <input name="username" value="{{ old('username') }}" class="form-control mb-1" placeholder="Username" aria-label="Username" autofocus>
                @error('username')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <input type="password" name="password" class="form-control mb-1 mt-2" placeholder="Password" aria-label="Password">
                @error('password')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <button class="btn btn-primary w-100 mt-3">Login</button>

                <div class="text-center mt-3 small text-muted">
                    Belum punya akun? <a href="{{ route('register') }}" class="link-orange">Register</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>