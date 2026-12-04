<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#047857">
    <title>@yield('title', 'Pendaftaran Santri') &middot; Roudhatul Muta'alimin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    @php
        $logoFile = collect(['images/logo.jpeg', 'images/logo.jpg', 'images/logo.png'])
            ->first(fn ($p) => file_exists(public_path($p)));
        $logoUrl = $logoFile ? asset($logoFile).'?v='.filemtime(public_path($logoFile)) : null;
    @endphp
    @if($logoUrl)<link rel="icon" href="{{ $logoUrl }}">@endif
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="@auth has-bottom-nav @endauth">
<header class="nav no-print">
    <div class="container">
        <a class="brand" href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.santri.index') : route('santri.dashboard')) : route('home') }}">
            @if($logoUrl)
                <img class="brand-logo-img" src="{{ $logoUrl }}" alt="Logo Roudhatul Muta'alimin">
            @else
                <span class="brand-logo">RM</span>
            @endif
            <span class="brand-text">
                <span class="brand-name">Roudhatul Muta'alimin</span>
                <span class="brand-sub">Madrasah Diniyyah</span>
            </span>
        </a>

        @auth
        <nav class="nav-desktop">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.santri.index') }}" class="{{ request()->routeIs('admin.santri.*') ? 'active' : '' }}">Santri</a>
                <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Pengaturan</a>
                <a href="{{ route('admin.guru.index') }}" class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">Kelola Guru</a>
            @else
                <a href="{{ route('santri.dashboard') }}" class="{{ request()->routeIs('santri.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('santri.formulir') }}" class="{{ request()->routeIs('santri.formulir*') ? 'active' : '' }}">Formulir</a>
                @if(auth()->user()->santri?->hasKartuSantri())
                    <a href="{{ route('santri.kartu') }}" class="{{ request()->routeIs('santri.kartu') ? 'active' : '' }}">Kartu Santri</a>
                @endif
            @endif
        </nav>
        @endauth

        <div class="nav-right">
            @auth
                <span class="user-chip">
                    <span class="user-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="logout-btn" title="Keluar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-neutral btn-sm">Masuk</a>
                @if(\App\Models\Setting::isPendaftaranDibuka())
                    <a href="{{ route('register') }}" class="btn btn-sm">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<main>
    <div class="container">
        @if(session('ok'))
            <div class="alert no-print">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18" style="flex:none;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
                <span>{{ session('ok') }}</span>
            </div>
        @endif
        @if(session('err'))
            <div class="alert alert-err no-print">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18" style="flex:none;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ session('err') }}</span>
            </div>
        @endif
        @yield('content')
    </div>
</main>

<footer class="footer no-print">
    &copy; {{ date('Y') }} Madrasah Diniyyah Roudhatul Muta'alimin
</footer>

@auth
<nav class="bottom-nav no-print" aria-label="Navigasi utama">
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.santri.index') }}" class="{{ request()->routeIs('admin.santri.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span>Santri</span>
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09c-.66 0-1.25.4-1.51 1z"/></svg>
            <span>Pengaturan</span>
        </a>
        <a href="{{ route('admin.guru.index') }}" class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span>Guru</span>
        </a>
    @else
        <a href="{{ route('santri.dashboard') }}" class="{{ request()->routeIs('santri.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('santri.formulir') }}" class="{{ request()->routeIs('santri.formulir*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Formulir</span>
        </a>
        @if(auth()->user()->santri?->hasKartuSantri())
        <a href="{{ route('santri.kartu') }}" class="{{ request()->routeIs('santri.kartu') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            <span>Kartu</span>
        </a>
        @endif
    @endif
</nav>
@endauth
</body>
</html>
