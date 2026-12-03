<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'OtoFix'))</title>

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
            --otofix-sidebar-width: 240px;
        }
        body { font-family: 'Inter', system-ui, sans-serif; background-color: var(--otofix-bg); color: #1F2937; }

        /* Sidebar */
        .otofix-sidebar { width: var(--otofix-sidebar-width); background-color: var(--otofix-sidebar); }
        @media (min-width: 992px) {
            .otofix-sidebar { position: fixed; inset: 0 auto 0 0; }
            .otofix-main { margin-left: var(--otofix-sidebar-width); }
        }
        .otofix-logo { width: 36px; height: 36px; background-color: var(--otofix-accent); border-radius: 10px; }
        .otofix-sidebar .nav-link {
            color: #CBD5E1; font-size: .85rem; font-weight: 500;
            padding: .6rem .85rem; border-radius: .5rem; display: flex; align-items: center; gap: .65rem;
        }
        .otofix-sidebar .nav-link:hover { background-color: rgba(255,255,255,.08); color: #fff; }
        .otofix-sidebar .nav-link.active { background-color: var(--otofix-primary); color: #fff; }
        .otofix-sidebar .nav-section {
            color: #94A3B8; font-size: .68rem; font-weight: 700; letter-spacing: .06em;
            padding: 1rem .85rem .35rem;
        }

        /* Top navbar */
        .otofix-topbar { background-color: #fff; border-bottom: 1px solid #E8EEF9; min-height: 56px; }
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
    @php($authUser = auth()->user())
    <div id="app">
        {{-- ===== Sidebar (offcanvas di layar kecil) ===== --}}
        <aside class="otofix-sidebar offcanvas-lg offcanvas-start text-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header d-lg-none border-bottom border-secondary-subtle">
                <span class="fw-bold" id="sidebarLabel">Menu</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-0">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white px-3 py-3">
                    <span class="otofix-logo d-flex align-items-center justify-content-center"><i class="bi bi-wrench-adjustable-circle-fill fs-5"></i></span>
                    <span class="fs-5 fw-semibold">OtoFix</span>
                </a>

                <nav class="nav flex-column px-2 pb-3">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('service-orders.*') ? 'active' : '' }}" href="{{ route('service-orders.index') }}">
                        <i class="bi bi-receipt"></i> Tiket Servis
                    </a>
                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                        <i class="bi bi-people"></i> Data Pelanggan
                    </a>

                    @if($authUser->role === 'admin')
                        <div class="nav-section text-uppercase">Master Data (Admin)</div>
                        <a class="nav-link {{ request()->routeIs('mechanics.*') ? 'active' : '' }}" href="{{ route('mechanics.index') }}">
                            <i class="bi bi-person-gear"></i> Data Mekanik
                        </a>
                        <a class="nav-link {{ request()->routeIs('service-types.*') ? 'active' : '' }}" href="{{ route('service-types.index') }}">
                            <i class="bi bi-gear"></i> Jenis Layanan
                        </a>
                    @endif
                </nav>
            </div>
        </aside>

        <div class="otofix-main d-flex flex-column min-vh-100">
            {{-- ===== Top Navbar ===== --}}
            <header class="otofix-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 py-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <small class="text-muted d-none d-sm-inline"><i class="bi bi-buildings me-1"></i>OtoFix System /</small>
                    <small class="fw-semibold">@yield('breadcrumb', trim($__env->yieldContent('page-title')) ?: 'Dashboard')</small>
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
