<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pendaftaran Santri') &middot; Roudhatul Muta'alimin</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-logo">&#9770;</span>
            <span>Roudhatul Muta'alimin<small>Yayasan Quran &amp; Iqro</small></span>
        </a>
        <nav class="nav-links">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.santri.index') }}">Dashboard Guru</a>
                @else
                    <a href="{{ route('santri.dashboard') }}">Dashboard</a>
                    <a href="{{ route('santri.formulir') }}">Formulir</a>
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
        @if(session('ok'))<div class="alert">&#10003; {{ session('ok') }}</div>@endif
        @yield('content')
    </div>
</main>

<footer class="footer">&copy; {{ date('Y') }} Yayasan Roudhatul Muta'alimin</footer>
</body>
</html>
