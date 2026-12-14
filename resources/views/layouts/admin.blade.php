<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - BBI Pandak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --oranye: #FF933E;
            --kuning: #FFCB56;
            --krem: #FFE9A9;
            --teks: #3d3630;
            --redup: #8c837a;
            --garis: #eee8e0;
        }
        body {
            background: #fcfaf7;
            color: var(--teks);
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            flex-shrink: 0;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid var(--garis);
        }
        .sidebar .brand i { color: var(--oranye); }
        .sidebar a {
            display: block;
            padding: 9px 16px;
            margin: 2px 8px;
            color: var(--teks);
            text-decoration: none;
            border-radius: 6px;
            border-left: 3px solid transparent;
        }
        .sidebar a i { margin-right: 6px; color: var(--redup); }
        .sidebar a:hover { background: #fff7df; }
        .sidebar a.active {
            background: var(--krem);
            border-left-color: var(--oranye);
            font-weight: 600;
        }
        .sidebar a.active i { color: var(--teks); }
        .sidebar .grup {
            font-size: 12px;
            color: var(--redup);
            padding: 16px 24px 4px;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--garis);
        }
        .topbar .akun { color: var(--teks); text-decoration: none; }
        .topbar .akun i { color: var(--oranye); }
        .badge-role { background: var(--krem); color: var(--teks); }

        /* Tombol, form, dan paginasi di semua halaman */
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
            --bs-btn-disabled-color: #3d2410;
            --bs-btn-disabled-bg: #FFCB56;
            --bs-btn-disabled-border-color: #FFCB56;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--oranye);
            box-shadow: 0 0 0 .2rem var(--krem);
        }
        .pagination {
            --bs-pagination-color: var(--teks);
            --bs-pagination-active-bg: #FF933E;
            --bs-pagination-active-border-color: #FF933E;
            --bs-pagination-active-color: #3d2410;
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
            <div class="brand fw-bold px-3 mb-3">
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

        <main class="flex-fill" style="min-width: 0">
            <div class="topbar px-4 py-2 d-flex justify-content-end align-items-center gap-3">
                <a href="{{ url('/akun') }}" class="akun">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->nama_lengkap }}
                </a>
                <span class="badge badge-role">{{ auth()->user()->role }}</span>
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
