<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pendaftaran Santri') &middot; Roudhatul Muta'alimin</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav no-print">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-logo">&#9770;</span>
            <span>Roudhatul Muta'alimin<small>Yayasan Quran &amp; Iqro</small></span>
        </a>
        <nav class="nav-links">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.santri.index') }}" class="{{ request()->routeIs('admin.santri.*') ? 'active' : '' }}">Santri</a>
                    <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Pengaturan</a>
                    <a href="{{ route('admin.guru.index') }}" class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">Kelola Guru</a>
                @else
                    <a href="{{ route('santri.dashboard') }}" class="{{ request()->routeIs('santri.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('santri.formulir') }}" class="{{ request()->routeIs('santri.formulir*') ? 'active' : '' }}">Formulir</a>
                @endif
                <span class="user hide-sm">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="link">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-gold btn-sm">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    <div class="container">
        @if(session('ok'))<div class="alert no-print">&#10003; {{ session('ok') }}</div>@endif
        @if(session('err'))<div class="alert alert-err no-print">&#9888; {{ session('err') }}</div>@endif
        @yield('content')
    </div>
</main>

<footer class="footer no-print">&copy; {{ date('Y') }} Yayasan Roudhatul Muta'alimin</footer>
</body>
</html>
