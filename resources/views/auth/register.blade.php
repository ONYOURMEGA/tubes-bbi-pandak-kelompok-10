<!doctype html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Register - BBI Pandak</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        .btn-orange {
            background-color: #f97316;
            border-color: #f97316;
            color: #fff;
        }
        .btn-orange:hover,
        .btn-orange:focus {
            background-color: #ea580c;
            border-color: #ea580c;
            color: #fff;
        }
        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.25);
        }
        .link-orange {
            color: #ea580c;
            text-decoration: none;
        }
        .link-orange:hover {
            color: #c2410c;
            text-decoration: underline;
        }
    </style>
</head>
<body class='bg-light d-flex align-items-center' style='min-height: 100vh'>
<div class='card mx-auto shadow-sm' style='width:380px'>
    <div class='card-body p-4'>
        <h6 class='text-center mb-4'>Daftar Akun<br>BBI Pandak</h6>
        <form method='POST' action='{{ route('register.store') }}'>
            @csrf

            <input name='nama_lengkap' value='{{ old('nama_lengkap') }}' class='form-control mb-1' placeholder='Nama Lengkap' autofocus>
            @error('nama_lengkap') <div class='text-danger small mb-2'>{{ $message }}</div>@enderror

            <input name='username' value='{{ old('username') }}' class='form-control mb-1 mt-2' placeholder='Username'>
            @error('username') <div class='text-danger small mb-2'>{{ $message }}</div>@enderror

            <input type='password' name='password' class='form-control mb-1 mt-2' placeholder='Password'>
            @error('password') <div class='text-danger small mb-2'>{{ $message }}</div>@enderror

            <input type='password' name='password_confirmation' class='form-control mb-1 mt-2' placeholder='Konfirmasi Password'>

            <button class='btn btn-orange w-100 mt-3'>Daftar</button>
            <div class='text-center mt-3 small'>
                <a href='{{ route('login') }}' class='link-orange'>Sudah punya akun? Login</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>