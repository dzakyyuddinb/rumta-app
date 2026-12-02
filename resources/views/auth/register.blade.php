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
        <p>Buat akun untuk memulai pendaftaran santri baru.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('register') }}">@csrf
            <div class="field">
                <label>Nama Lengkap Santri <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap calon santri" required autofocus>
                @error('name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Email Aktif <span class="req">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autocomplete="email">
                @error('email')<div class="err">{{ $message }}</div>@enderror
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
    </div>

    <p class="muted small" style="text-align:center">
        Sudah punya akun? <a href="{{ route('login') }}" style="font-weight:600">Masuk di sini</a>
    </p>
</div>
@endsection
