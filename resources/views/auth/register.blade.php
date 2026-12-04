@extends('layouts.app')
@section('title','Daftar Santri')
@section('content')
@php
    $logoFile = collect(['images/logo.jpeg', 'images/logo.jpg', 'images/logo.png'])
        ->first(fn ($p) => file_exists(public_path($p)));
@endphp
<div class="auth-wrap">
    <div class="auth-brand">
        @if($logoFile)
            <img src="{{ asset($logoFile) }}?v={{ filemtime(public_path($logoFile)) }}" alt="Logo Roudhatul Muta'alimin">
        @endif
        <h1>Daftar Akun Santri</h1>
        <p>Buat akun menggunakan nomor HP / WhatsApp aktif untuk memulai pendaftaran.</p>
    </div>

    <div class="card">
        @if(! ($pendaftaranDibuka ?? \App\Models\Setting::isPendaftaranDibuka()))
            <div style="text-align:center;padding:8px 4px">
                <span class="badge b-ditolak" style="margin-bottom:10px">Pendaftaran Ditutup</span>
                <h2 style="margin-bottom:6px">Pendaftaran Sedang Ditutup</h2>
                <p class="muted small" style="margin-bottom:18px">Saat ini pendaftaran santri baru sedang tidak dibuka. Silakan hubungi pengurus Madrasah Diniyyah Roudhatul Muta'alimin untuk informasi gelombang berikutnya.</p>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <a href="{{ route('login') }}" class="btn btn-block">Masuk ke Akun</a>
                    <a href="{{ route('home') }}" class="btn btn-neutral btn-block">Kembali ke Beranda</a>
                </div>
            </div>
        @else
        <form method="POST" action="{{ route('register') }}">@csrf
            <div class="field">
                <label>Nama Lengkap Santri <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap calon santri" required autofocus>
                @error('name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Nomor HP / WhatsApp <span class="req">*</span></label>
                <input type="tel" inputmode="tel" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required autocomplete="tel">
                @error('phone')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Nomor HP ini digunakan untuk login ke akun santri.</small>
            </div>
            <div class="field">
                <label>Password <span class="req">*</span></label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                @error('password')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Konfirmasi Password <span class="req">*</span></label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
            </div>
            <button class="btn btn-block">Daftar &amp; Lanjut Isi Formulir</button>
        </form>
        @endif
    </div>

    <p class="muted small" style="text-align:center">
        Sudah punya akun? <a href="{{ route('login') }}" style="font-weight:600">Masuk di sini</a>
    </p>
</div>
@endsection
