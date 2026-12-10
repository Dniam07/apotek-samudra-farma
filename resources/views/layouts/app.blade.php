<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apotek Samudra Farma — Layanan informasi obat resmi, edukasi kesehatan, dan konsultasi online bersama Apoteker.">
    <title>@yield('title', 'Beranda') · Apotek Samudra Farma</title>
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body>
    <div class="nav-wrap">
        <header class="site-navbar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon" aria-hidden="true">+</span>
                <span>
                    <strong class="brand-title">Apotek Samudra Farma</strong>
                    <span class="brand-sub">Layanan Kesehatan &amp; Farmasi Terpercaya</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                @if(Route::has('medicines.index'))
                    <a href="{{ route('medicines.index') }}" class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}">Obat</a>
                @endif
                @if(Route::has('consultations.create'))
                    <a href="{{ route('consultations.create') }}" class="nav-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}">Konsultasi</a>
                @endif
                <a href="{{ route('home') }}#lokasi" class="nav-link">Lokasi</a>
                @if(Route::has('articles.index'))
                    <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Artikel</a>
                @endif
            </nav>

            <div class="nav-actions">
                @auth
                    @if(auth()->user()->hasRole('admin') && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-teal btn-sm">Panel Admin</a>
                    @elseif(auth()->user()->hasRole('apoteker') && Route::has('apoteker.consultations.index'))
                        <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-teal btn-sm">Panel Apoteker</a>
                    @elseif(Route::has('consultations.index'))
                        <a href="{{ route('consultations.index') }}" class="nav-link {{ request()->routeIs('consultations.index', 'consultations.show') ? 'active' : '' }}">Riwayat</a>
                    @endif

                    <span class="user-pill">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk →</a>
                @endauth
            </div>
        </header>
    </div>

    <main class="page-main">
        <div class="container">
            @include('layouts.flash')
            @yield('content')
        </div>
    </main>

    <footer class="site-footer" id="lokasi">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <h3>Apotek Samudra Farma</h3>
                    <p>Jl. Samudra Raya No. 45, Kec. Samudra, Purwokerto · Telp: (0281) 5589-2400</p>
                    <p><strong>Buka Setiap Hari: 07:00 – 22:00 WIB (Apoteker Siaga)</strong></p>
                </div>
                <div class="hero-cta">
                    <a href="https://maps.google.com/?q=Purwokerto" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Petunjuk Arah (Google Maps)</a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-teal btn-sm">Hubungi WhatsApp Apotek</a>
                </div>
            </div>
            <div class="footer-copy">© {{ date('Y') }} Apotek Samudra Farma. Hak Cipta Dilindungi.</div>
        </div>
    </footer>

    <script src="{{ asset('js/apotek.js') }}" defer></script>
</body>
</html>
