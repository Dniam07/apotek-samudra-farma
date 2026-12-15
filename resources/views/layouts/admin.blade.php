<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Panel Apotek Samudra Farma</title>
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body class="admin-body">
    @php
        $authUser = auth()->user();
        $displayName = $authUser?->name ?? 'Staf Apotek';
        $displayEmail = $authUser?->email ?? '-';
        $displayRole = $authUser?->role?->name ?? 'Staf';
        $isAdmin = $authUser?->hasRole('admin') ?? false;
        $isStaff = $authUser?->hasRole('admin', 'apoteker') ?? false;
        $pendingConsultationsCount = $isStaff
            ? \App\Models\Consultation::where('status', 'menunggu')->count()
            : 0;
        $initials = collect(explode(' ', trim($displayName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'SF';
    @endphp

    <div class="admin-shell">
        {{-- Full-Height Forest Green Sidebar --}}
        <aside class="admin-sidebar" aria-label="Menu panel admin dan apoteker">
            <div>
                <a href="{{ $isStaff ? route('admin.dashboard') : route('home') }}" class="admin-brand">
                    <span class="admin-brand-icon" aria-hidden="true"><i data-lucide="plus"></i></span>
                    <span>
                        <strong>Samudra Farma</strong>
                        <span>{{ $isAdmin ? 'Panel Manajemen Admin' : 'Panel Apoteker Klinis' }}</span>
                    </span>
                </a>

                @if ($isStaff)
                    <div class="side-group-label">Utama</div>
                    <nav class="side-nav">
                        <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="side-link-left"><i data-lucide="layout-grid"></i> Dashboard</span>
                        </a>
                    </nav>

                    <div class="side-group-label">Layanan Klinis (Apoteker)</div>
                    <nav class="side-nav">
                        <a href="{{ route('apoteker.consultations.index') }}" class="side-link {{ request()->routeIs('apoteker.consultations.*') ? 'active' : '' }}">
                            <span class="side-link-left"><i data-lucide="message-square"></i> Antrean Konsultasi</span>
                            @if ($pendingConsultationsCount > 0)
                                <span class="side-pill">{{ $pendingConsultationsCount }}</span>
                            @endif
                        </a>
                    </nav>
                @endif

                @if ($isAdmin)
                    <div class="side-group-label">Master Data (Admin)</div>
                    <nav class="side-nav">
                        <a href="{{ route('admin.medicines.index') }}" class="side-link {{ request()->routeIs('admin.medicines.*') ? 'active' : '' }}">
                            <span class="side-link-left"><i data-lucide="pill"></i> Data &amp; Stok Obat</span>
                        </a>
                        <a href="{{ route('admin.staff.index') }}" class="side-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                            <span class="side-link-left"><i data-lucide="users"></i> Akun Staf &amp; Apoteker</span>
                        </a>
                        <a href="{{ route('admin.articles.index') }}" class="side-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <span class="side-link-left"><i data-lucide="file-text"></i> Artikel Kesehatan</span>
                        </a>
                    </nav>
                @endif

                <div class="side-group-label">Pengaturan</div>
                <nav class="side-nav">
                    <a href="{{ route('profile.edit') }}" class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="side-link-left"><i data-lucide="user-cog"></i> Profil &amp; Password</span>
                    </a>
                </nav>
            </div>

            <div class="side-bottom">
                <button type="button" class="side-user-card" data-modal-open="modal-profile-logout">
                    <span class="side-avatar">{{ $initials }}</span>
                    <span class="side-user-meta">
                        <strong>{{ $displayName }}</strong>
                        <span>{{ $displayRole }} · Aktif</span>
                    </span>
                    <i data-lucide="log-out" style="color:#94A3B8;"></i>
                </button>
            </div>
        </aside>

        {{-- Full-Width Main Workspace with Sticky Topbar --}}
        <div class="admin-workspace">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <small>Apotek Samudra Farma / @yield('title', 'Dashboard')</small>
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>
                <div class="admin-topbar-right">
                    <span class="badge badge-success">● Apoteker Siaga · 07:00–22:00 WIB</span>
                    <a href="{{ route('home') }}" class="btn btn-outline btn-sm">
                        <i data-lucide="external-link"></i> Lihat Website Publik
                    </a>
                </div>
            </header>

            <main class="admin-main">
                @include('layouts.flash')
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Modal Profil & Logout --}}
    <div class="modal-backdrop" id="modal-profile-logout" role="dialog" aria-modal="true">
        <div class="modal-box" style="max-width:400px;">
            <h3>Profil Staf &amp; Sesi</h3>
            <p class="modal-sub">{{ $displayName }} · {{ $displayRole }} ({{ $displayEmail }})</p>
            <div class="list-stack" style="margin-bottom:14px;">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline btn-block">
                    <i data-lucide="settings"></i> Edit Profil &amp; Password
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline btn-block">
                    <i data-lucide="external-link"></i> Lihat Website Publik
                </a>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-danger-solid btn-block">
                            <i data-lucide="log-out"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i data-lucide="log-in"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/apotek.js') }}" defer></script>
</body>
</html>
