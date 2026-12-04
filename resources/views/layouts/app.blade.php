<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'OtoFix'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/otofix-logo.png') }}">

    <!-- Fonts & Icons -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --otofix-sidebar: #1E2D4A;
            --otofix-primary: #1E3A8A;
            --otofix-accent: #F97316;
            --otofix-bg: #F1F5FF;
            --otofix-sidebar-width: 248px;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: var(--otofix-bg);
            color: #1F2937;
            overflow-x: hidden;
        }

        /* ===== Sidebar ===== */
        .otofix-sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--otofix-sidebar-width);
            background-color: var(--otofix-sidebar);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            z-index: 1045;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12);
            transition: transform .25s ease;
        }
        .otofix-sidebar-header {
            min-height: 60px;
            padding: .75rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .otofix-logo-img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            border-radius: 9px;
            display: block;
            flex-shrink: 0;
        }
        .otofix-sidebar .nav-link {
            color: #CBD5E1;
            font-size: .875rem;
            font-weight: 500;
            padding: .65rem .9rem;
            margin-bottom: .2rem;
            border-radius: .6rem;
            display: flex;
            align-items: center;
            gap: .7rem;
            transition: background-color .15s ease, color .15s ease;
        }
        .otofix-sidebar .nav-link i {
            font-size: 1rem;
            opacity: .9;
        }
        .otofix-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }
        .otofix-sidebar .nav-link.active {
            background-color: var(--otofix-primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 43, 112, 0.35);
        }
        .otofix-sidebar .nav-section {
            color: #94A3B8;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .07em;
            padding: 1.1rem .9rem .4rem;
        }

        /* ===== Main & Responsive Collapse ===== */
        .otofix-main {
            min-height: 100vh;
            transition: margin-left .25s ease;
        }
        .otofix-backdrop {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.45);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }

        /* Desktop >= 992px: default terbuka, bisa di-collapse */
        @media (min-width: 992px) {
            .otofix-sidebar { transform: translateX(0); }
            .otofix-main { margin-left: var(--otofix-sidebar-width); }

            body.sidebar-collapsed .otofix-sidebar { transform: translateX(-100%); }
            body.sidebar-collapsed .otofix-main { margin-left: 0; }
        }

        /* Mobile / Tablet < 992px: default tersembunyi, buka sebagai drawer */
        @media (max-width: 991.98px) {
            .otofix-sidebar { transform: translateX(-100%); }
            .otofix-main { margin-left: 0; }

            body.sidebar-open .otofix-sidebar { transform: translateX(0); }
            body.sidebar-open .otofix-backdrop { opacity: 1; visibility: visible; }
        }

        /* ===== Top Navbar ===== */
        .otofix-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #E8EEF9;
            min-height: 60px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .btn-sidebar-toggle {
            width: 36px;
            height: 36px;
            border-radius: .55rem;
            border: 1px solid #E2E8F0;
            background-color: #F8FAFC;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease;
        }
        .btn-sidebar-toggle:hover {
            background-color: #EBF1FF;
            border-color: #CBD5E1;
            color: var(--otofix-primary);
        }
        .otofix-user { background-color: #F1F5FF; border-radius: .6rem; padding: .3rem .75rem; }
        .otofix-avatar {
            width: 32px; height: 32px; border-radius: 50%; background-color: var(--otofix-primary);
            color: #fff; font-weight: 700; font-size: .85rem;
        }
        .badge-role { background-color: var(--otofix-primary); color: #fff; font-size: .62rem; letter-spacing: .04em; }

        .page-title { color: var(--otofix-primary); font-weight: 700; }
    </style>
    @stack('styles')
</head>
<body>
@auth
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('otofix_sidebar_collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>
    @php($authUser = auth()->user())
    <div id="app">
        {{-- Backdrop untuk mobile --}}
        <div class="otofix-backdrop" id="sidebarBackdrop"></div>

        {{-- ===== Sidebar ===== --}}
        <aside class="otofix-sidebar" id="sidebarMenu" aria-label="Navigasi Utama">
            <div class="otofix-sidebar-header d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                    <img src="{{ asset('images/otofix-logo.png') }}" alt="Logo OtoFix" class="otofix-logo-img">
                    <span class="fs-5 fw-bold" style="letter-spacing:-.01em;">OtoFix</span>
                </a>
                <button type="button" class="btn btn-sm text-white-50 d-lg-none p-1" id="sidebarClose" aria-label="Tutup menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <nav class="nav flex-column px-2 py-3 flex-grow-1 overflow-y-auto">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('service-orders.*') ? 'active' : '' }}" href="{{ route('service-orders.index') }}">
                    <i class="bi bi-receipt"></i>
                    <span>Tiket Servis</span>
                </a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Data Pelanggan</span>
                </a>

                @if($authUser->role === 'admin')
                    <div class="nav-section text-uppercase">Master Data (Admin)</div>
                    <a class="nav-link {{ request()->routeIs('mechanics.*') ? 'active' : '' }}" href="{{ route('mechanics.index') }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Data Mekanik</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('service-types.*') ? 'active' : '' }}" href="{{ route('service-types.index') }}">
                        <i class="bi bi-gear"></i>
                        <span>Jenis Layanan</span>
                    </a>
                @endif
            </nav>
        </aside>

        <div class="otofix-main d-flex flex-column">
            {{-- ===== Top Navbar ===== --}}
            <header class="otofix-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 py-2">
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <button class="btn-sidebar-toggle" type="button" id="sidebarToggle" aria-label="Buka atau tutup sidebar" title="Buka / Tutup Sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="d-flex align-items-center gap-1">
                        <small class="text-muted d-none d-sm-inline"><i class="bi bi-buildings me-1"></i>OtoFix System /</small>
                        <small class="fw-semibold">@yield('breadcrumb', trim($__env->yieldContent('page-title')) ?: 'Dashboard')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <div class="otofix-user d-flex align-items-center gap-2">
                        <span class="otofix-avatar d-flex align-items-center justify-content-center">{{ strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                        <div class="lh-1 d-none d-sm-block">
                            <div class="fw-semibold small">{{ $authUser->name }}</div>
                            <small class="text-muted" style="font-size:.68rem;">{{ $authUser->role === 'admin' ? 'Administrator' : 'Kasir Bengkel' }}</small>
                        </div>
                        <span class="badge badge-role rounded-pill">{{ strtoupper($authUser->role) }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger text-decoration-none fw-semibold small p-0">
                            <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- ===== Konten ===== --}}
            <main class="flex-grow-1 p-3 p-lg-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @hasSection('page-title')
                    <h1 class="h3 page-title mb-4">@yield('page-title')</h1>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn  = document.getElementById('sidebarClose');
            const backdrop  = document.getElementById('sidebarBackdrop');
            const isDesktop = () => window.innerWidth >= 992;

            function closeMobile() {
                document.body.classList.remove('sidebar-open');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (isDesktop()) {
                        const collapsed = document.body.classList.toggle('sidebar-collapsed');
                        localStorage.setItem('otofix_sidebar_collapsed', collapsed ? '1' : '0');
                    } else {
                        document.body.classList.toggle('sidebar-open');
                    }
                });
            }

            if (closeBtn) closeBtn.addEventListener('click', closeMobile);
            if (backdrop) backdrop.addEventListener('click', closeMobile);

            window.addEventListener('resize', function () {
                if (isDesktop()) closeMobile();
            });
        })();
    </script>
@else
    {{-- Halaman tamu (login / register / reset password) --}}
    <div id="app">
        <main class="py-4">
            @yield('content')
        </main>
    </div>
@endauth
@stack('scripts')
</body>
</html>