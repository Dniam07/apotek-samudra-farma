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
                <span class="brand-icon" aria-hidden="true"><i data-lucide="plus"></i></span>
                <span>
                    <strong class="brand-title">Apotek Samudra Farma</strong>
                    <span class="brand-sub">Layanan Kesehatan &amp; Farmasi Terpercaya</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('medicines.index') }}" class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}">Obat</a>
                <a href="{{ route('consultations.create') }}" class="nav-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}">Konsultasi</a>
                <a href="{{ route('home') }}#lokasi" class="nav-link">Lokasi</a>
                <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Artikel</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('consultations.index') }}" class="nav-link {{ request()->routeIs('consultations.index', 'consultations.show') ? 'active' : '' }}">Riwayat</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Panel Admin</a>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                    Login Admin
                    <i data-lucide="arrow-right"></i>
                </a>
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
                    <p>Jl. Samudra Raya No. 45, Kec. Samudra, Kota Sehat · Telp: (021) 5589-2400</p>
                    <p><strong>Buka Setiap Hari: 07:00 – 22:00 WIB (Apoteker Siaga)</strong></p>
                </div>
                <div class="hero-cta">
                    <a href="https://maps.google.com/?q=Purwokerto" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                        <i data-lucide="navigation"></i>
                        Petunjuk Arah (Google Maps)
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-teal btn-sm">
                        <i data-lucide="phone"></i>
                        Hubungi WhatsApp Apotek
                    </a>
                </div>
            </div>
            <div class="footer-copy">© {{ date('Y') }} Apotek Samudra Farma. Hak Cipta Dilindungi.</div>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/apotek.js') }}" defer></script>
</body>
</html>
