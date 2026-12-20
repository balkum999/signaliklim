<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiagaIklim — Pantau Kualitas Udara & Bencana Iklim')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --si-bg: #f4f7fb;
            --si-primary: #0f766e;
            --si-primary-dark: #115e59;
            --si-dark: #0f172a;
            --si-card-radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--si-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-siaga {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #10b981, #0d9488);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.1rem;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.92rem;
            border-radius: 8px;
            padding: 0.45rem 0.85rem !important;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff !important;
        }

        .nav-link.active {
            background-color: rgba(16, 185, 129, 0.18);
            color: #34d399 !important;
            font-weight: 600;
        }

        .card-modern {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: var(--si-card-radius);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        .btn-teal {
            background-color: var(--si-primary);
            border-color: var(--si-primary);
            color: #fff;
            font-weight: 600;
        }

        .btn-teal:hover {
            background-color: var(--si-primary-dark);
            border-color: var(--si-primary-dark);
            color: #fff;
        }

        main {
            flex: 1;
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-siaga sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('peta.index') }}">
            <span class="brand-icon"><i class="bi bi-globe-asia-australia"></i></span>
            <span>Siaga<span class="text-info">Iklim</span></span>
            <span class="badge bg-success bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill fw-semibold" style="font-size: 0.7rem;">SDG 13</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peta.index') ? 'active' : '' }}" href="{{ route('peta.index') }}">
                        <i class="bi bi-map me-1"></i> Peta Pantau
                    </a>
                </li>

                {{-- Menu Grafik Udara (Anggota 2) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('udara.grafik') ? 'active' : '' }}" href="{{ route('udara.grafik') }}">
                        <i class="bi bi-graph-up-arrow me-1"></i> Grafik Udara
                    </a>
                </li>

                @auth
                    {{-- Menu Pelaporan Warga (Anggota 3) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bencana.lapor') ? 'active' : '' }}" href="{{ route('bencana.lapor') }}">
                            <i class="bi bi-exclamation-triangle me-1"></i> Lapor Bencana
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bencana.riwayat') ? 'active' : '' }}" href="{{ route('bencana.riwayat') }}">
                            <i class="bi bi-clock-history me-1"></i> Riwayat Laporan
                        </a>
                    </li>

                    {{-- Menu Khusus Admin --}}
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('wilayah.*') ? 'active' : '' }}" href="{{ route('wilayah.index') }}">
                                <i class="bi bi-geo-alt me-1"></i> Master Wilayah
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people me-1"></i> Manajemen User
                            </a>
                        </li>
                    @endif

                    {{-- Menu Operasional Admin & Petugas (Anggota 2 & 3) --}}
                    @if(in_array(Auth::user()->role, ['admin', 'petugas']))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('udara/*') && !request()->routeIs('udara.grafik') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-wind me-1"></i> Modul Udara
                            </a>
                            <ul class="dropdown-menu shadow border-0 rounded-3">
                                <li><a class="dropdown-item" href="{{ route('udara.stasiun.index') }}">Stasiun Pantau</a></li>
                                <li><a class="dropdown-item" href="{{ route('udara.log.index') }}">Input & Log ISPU</a></li>
                                <li><a class="dropdown-item" href="{{ route('udara.mitigasi.index') }}">Panduan Mitigasi</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bencana.verifikasi.*') ? 'active' : '' }}" href="{{ route('bencana.verifikasi.index') }}">
                                <i class="bi bi-shield-check me-1"></i> Verifikasi Bencana
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                @guest
                    <li class="nav-item">
                        <a class="nav-link text-light" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-teal btn-sm px-3 py-2 rounded-pill" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i> Daftar Warga
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white bg-white bg-opacity-10 rounded-pill px-3" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 text-info"></i>
                            <span class="small fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="badge bg-info text-dark text-uppercase" style="font-size: 0.65rem;">{{ Auth::user()->role }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="small fw-bold text-dark">{{ Auth::user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-gear me-2"></i>Profil Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar dari Akun
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between fade show" role="alert">
                <div><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between fade show" role="alert">
                <div><i class="bi bi-exclamation-octagon-fill me-2"></i>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small gap-2">
        <div><strong>SiagaIklim</strong> — Platform Pemantauan Kualitas Udara & Peringatan Dini Bencana Iklim</div>
        <div>Mendukung Target <strong>SDG 13: Climate Action</strong></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@stack('scripts')
</body>
</html>