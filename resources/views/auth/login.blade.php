@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="card auth">
    <h2>Masuk</h2>
    <p class="sub">Silakan masuk sebagai santri atau guru.</p>
    <form method="POST" action="{{ route('login') }}">@csrf
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="field"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label></div>
        <button class="btn btn-block">Masuk</button>
    </form>
    <p style="text-align:center;margin:16px 0 0;font-size:14px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
