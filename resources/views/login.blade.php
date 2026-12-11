<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - BBI Pandak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="card mx-auto shadow-sm" style="width: 380px;">
        <div class="card-body p-4">
            <h6 class="text-center mb-4">
                Sistem Informasi Pencatatan Kegiatan Produksi Benih Ikan<br>
                BBI Pandak
            </h6>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <input name="username" value="{{ old('username') }}" class="form-control mb-1" placeholder="Username" autofocus>
                @error('username')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <input type="password" name="password" class="form-control mb-1 mt-2" placeholder="Password">
                @error('password')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <button class="btn btn-primary w-100 mt-3">Login</button>
            </form>
        </div>
    </div>
</body>
</html>