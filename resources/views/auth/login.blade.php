@extends('layouts.app')
@section('title','Masuk')
@section('content')
@php
    $logoFile = collect(['images/logo.jpeg', 'images/logo.jpg', 'images/logo.png'])
        ->first(fn ($p) => file_exists(public_path($p)));
    $activeTab = old('login_as', request('as') === 'guru' ? 'guru' : 'santri');
    if (! in_array($activeTab, ['santri', 'guru'], true)) {
        $activeTab = 'santri';
    }
@endphp
<div class="auth-wrap">
    <div class="auth-brand">
        @if($logoFile)
            <img src="{{ asset($logoFile) }}?v={{ filemtime(public_path($logoFile)) }}" alt="Logo Roudhatul Muta'alimin">
        @endif
        <h1>Selamat Datang</h1>
        <p id="loginSubtitle">
            {{ $activeTab === 'guru' ? 'Masuk menggunakan akun guru / pengajar Madrasah Diniyyah.' : "Masuk menggunakan akun santri / orang tua." }}
        </p>
    </div>

    <div class="card">
        <div class="auth-tabs" role="tablist" aria-label="Pilih peran login">
            <button type="button" role="tab" id="tabSantri"
                class="auth-tab {{ $activeTab === 'santri' ? 'active' : '' }}"
                aria-selected="{{ $activeTab === 'santri' ? 'true' : 'false' }}"
                onclick="switchLoginTab('santri')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Santri</span>
            </button>
            <button type="button" role="tab" id="tabGuru"
                class="auth-tab {{ $activeTab === 'guru' ? 'active' : '' }}"
                aria-selected="{{ $activeTab === 'guru' ? 'true' : 'false' }}"
                onclick="switchLoginTab('guru')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Guru</span>
            </button>
        </div>

        <form method="POST" action="{{ route('login') }}">@csrf
            <input type="hidden" name="login_as" id="loginAs" value="{{ $activeTab }}">
            <div class="field">
                <label>Alamat Email</label>
                <input type="email" id="loginEmail" name="email" value="{{ old('email') }}"
                    placeholder="{{ $activeTab === 'guru' ? 'guru@rumta.test' : 'santri@email.com' }}"
                    required autofocus autocomplete="email">
                @error('email')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
            </div>
            <div class="field">
                <label class="check"><input type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
            </div>
            <button class="btn btn-block" id="loginBtn">
                {{ $activeTab === 'guru' ? 'Masuk sebagai Guru' : 'Masuk sebagai Santri' }}
            </button>
        </form>
    </div>

    <p class="muted small" id="santriRegisterNote" style="text-align:center;{{ $activeTab === 'guru' ? 'display:none' : '' }}">
        Belum punya akun santri? <a href="{{ route('register') }}" style="font-weight:600">Daftar Sekarang</a>
    </p>
    <p class="muted xs" id="guruLoginNote" style="text-align:center;{{ $activeTab === 'guru' ? '' : 'display:none' }}">
        Akun guru dikelola oleh admin Madrasah Diniyyah Roudhatul Muta'alimin.
    </p>
</div>

<script>
function switchLoginTab(role) {
    const isGuru = role === 'guru';
    document.getElementById('loginAs').value = role;
    document.getElementById('tabSantri').classList.toggle('active', !isGuru);
    document.getElementById('tabGuru').classList.toggle('active', isGuru);
    document.getElementById('tabSantri').setAttribute('aria-selected', String(!isGuru));
    document.getElementById('tabGuru').setAttribute('aria-selected', String(isGuru));
    document.getElementById('loginSubtitle').textContent = isGuru
        ? 'Masuk menggunakan akun guru / pengajar Madrasah Diniyyah.'
        : 'Masuk menggunakan akun santri / orang tua.';
    document.getElementById('loginEmail').placeholder = isGuru ? 'guru@rumta.test' : 'santri@email.com';
    document.getElementById('loginBtn').textContent = isGuru ? 'Masuk sebagai Guru' : 'Masuk sebagai Santri';
    document.getElementById('santriRegisterNote').style.display = isGuru ? 'none' : '';
    document.getElementById('guruLoginNote').style.display = isGuru ? '' : 'none';
}
</script>
@endsection
