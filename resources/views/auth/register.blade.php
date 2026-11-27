@extends('layouts.app')
@section('title','Daftar')
@section('content')
<div class="card auth">
    <h2>Daftar Akun Santri</h2>
    <p class="sub">Buat akun untuk memulai pendaftaran.</p>
    <form method="POST" action="{{ route('register') }}">@csrf
        <div class="field"><label>Nama Lengkap Santri</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Password</label>
            <input type="password" name="password" required>
            @error('password')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required></div>
        <button class="btn btn-block">Daftar</button>
    </form>
    <p style="text-align:center;margin:16px 0 0;font-size:14px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
