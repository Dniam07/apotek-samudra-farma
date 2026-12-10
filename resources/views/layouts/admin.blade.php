<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Panel Apotek Samudra Farma</title>
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body>
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->hasRole('admin');
        $isApoteker = $user && $user->hasRole('apoteker');
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Menu panel staf">
            <div>
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('home') }}" class="side-brand">
                    <span class="role-chip">{{ $isAdmin ? 'ADM' : 'APT' }}</span>
                    <span>
                        <strong class="brand-title">Samudra Farma</strong>
                        <span class="brand-sub">{{ $isAdmin ? 'Panel Admin' : 'Panel Apoteker' }}</span>
                    </span>
                </a>

                <nav class="side-nav">
                    @if(Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span>📊</span> Dashboard
                        </a>
                    @endif

                    @if($isApoteker && Route::has('apoteker.consultations.index'))
                        <a href="{{ route('apoteker.consultations.index') }}" class="side-link {{ request()->routeIs('apoteker.consultations.*') ? 'active' : '' }}">
                            <span>💬</span> Antrean Konsultasi
                        </a>
                    @endif

                    @if($isAdmin && Route::has('admin.medicines.index'))
                        <a href="{{ route('admin.medicines.index') }}" class="side-link {{ request()->routeIs('admin.medicines.*') ? 'active' : '' }}">
                            <span>💊</span> Data &amp; Stok Obat
                        </a>
                    @endif

                    @if($isAdmin && Route::has('admin.staff.index'))
                        <a href="{{ route('admin.staff.index') }}" class="side-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                            <span>👥</span> Akun Staf
                        </a>
                    @endif

                    @if($isAdmin && Route::has('admin.articles.index'))
                        <a href="{{ route('admin.articles.index') }}" class="side-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <span>📰</span> Artikel Kesehatan
                        </a>
                    @endif

                    @if(Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <span>⚙️</span> Profil Saya
                        </a>
                    @endif
                </nav>
            </div>

            <div class="side-footer">
                <div class="side-user">
                    <strong>{{ $user?->name }}</strong>
                    <span>{{ $user?->role?->name }} · {{ $user?->email }}</span>
                </div>
                <a href="{{ route('home') }}" class="btn btn-outline btn-sm btn-block">↗ Lihat Website</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-delete btn-block">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @include('layouts.flash')
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/apotek.js') }}" defer></script>
</body>
</html>
