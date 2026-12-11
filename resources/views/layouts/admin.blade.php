<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - BBI Pandak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
        }
        .sidebar {
            width: 230px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #dde3ea;
        }
        .sidebar a {
            display: block;
            padding: 9px 16px;
            margin: 2px 8px;
            color: #334155;
            text-decoration: none;
            border-radius: 6px;
        }
        .sidebar a.active {
            background: #475f7a;
            color: #fff;
        }
        .sidebar .grup {
            font-size: 12px;
            color: #94a3b8;
            padding: 12px 24px 4px;
        }
    </style>
</head>
<body>
    @php
        $menu = [
            ['Dashboard', '/dashboard', 'bi-house'],
            ['Seleksi Induk', '/seleksi-induk', 'bi-people'],
            ['Pemijahan', '/pemijahan', 'bi-egg'],
            ['Pemeliharaan', '/pemeliharaan', 'bi-droplet'],
            ['Panen', '/panen', 'bi-basket'],
            ['Laporan', '/laporan', 'bi-file-text'],
        ];

        $master = [
            ['Jenis Ikan', '/jenis-ikan'],
            ['Kolam', '/kolam'],
            ['Pengguna', '/pengguna'],
        ];
    @endphp

    <div class="d-flex">
        <nav class="sidebar pt-3">
            <div class="fw-bold px-3 mb-3">
                <i class="bi bi-water"></i> BBI Pandak
            </div>

            @foreach($menu as [$nama, $url, $ikon])
                <a href="{{ url($url) }}" class="{{ request()->is(ltrim($url, '/') . '*') ? 'active' : '' }}">
                    <i class="bi {{ $ikon }}"></i> {{ $nama }}
                </a>
            @endforeach

            @if(auth()->user()->isAdmin())
                <div class="grup">DATA MASTER</div>
                @foreach($master as [$nama, $url])
                    <a href="{{ url($url) }}" class="{{ request()->is(ltrim($url, '/') . '*') ? 'active' : '' }}">
                        {{ $nama }}
                    </a>
                @endforeach
            @endif
        </nav>

        <main class="flex-fill">
            <div class="bg-white border-bottom px-4 py-2 d-flex justify-content-end align-items-center gap-3">
                <a href="{{ url('/akun') }}" class="text-decoration-none">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->nama_lengkap }}
                </a>
                <span class="badge text-bg-secondary">{{ auth()->user()->role }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Keluar</button>
                </form>
            </div>

            <div class="p-4">
                @foreach(['success' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $kunci => $kelas)
                    @if(session($kunci))
                        <div class="alert alert-{{ $kelas }} alert-dismissible">
                            {{ session($kunci) }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                @endforeach

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>