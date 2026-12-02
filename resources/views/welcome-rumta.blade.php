@extends('layouts.app')
@section('title', 'Pendaftaran Santri Baru')
@section('content')
<section class="hero">
    <div class="hero-inner">
        <div class="hero-pill">Pendaftaran Santri Baru Dibuka</div>
        <div class="ayat">&#1576;&#1616;&#1587;&#1618;&#1605;&#1616; &#1575;&#1604;&#1604;&#1617;&#1614;&#1607;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1618;&#1605;&#1614;&#1606;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1616;&#1610;&#1605;&#1616;</div>
        <h1>Belajar Al-Qur'an &amp; Iqro Bersama Roudhatul Muta'alimin</h1>
        <p>Daftarkan putra-putri Anda secara online dengan mudah. Tersedia masa percobaan belajar 1&ndash;2 bulan sebelum pembayaran.</p>
        <div class="hero-actions">
            @auth
                <a class="btn btn-white" href="{{ auth()->user()->isAdmin() ? route('admin.santri.index') : route('santri.dashboard') }}">Buka Dashboard</a>
            @else
                <a class="btn btn-white" href="{{ route('register') }}">Daftar Santri Baru</a>
                <a class="btn btn-outline-light" href="{{ route('login') }}">Sudah Punya Akun</a>
            @endauth
        </div>
        <div class="hero-meta">
            <span>Jadwal Sore</span>
            <span>Masa Percobaan 1&ndash;2 Bulan</span>
            <span>Kapasitas 50&ndash;150 Santri</span>
        </div>
    </div>
</section>

<div class="card">
    <div class="card-head">
        <div>
            <h2>Program Belajar</h2>
            <p class="muted small" style="margin:0">Pilih program sesuai kemampuan awal ananda.</p>
        </div>
    </div>
    <div class="grid grid-3">
        <div class="program-card">
            <div class="program-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <h3>Program Iqro</h3>
            <p class="muted small">Pengenalan huruf hijaiyah hingga lancar membaca dari jilid 1 sampai 6 dengan bimbingan sabar.</p>
        </div>
        <div class="program-card">
            <div class="program-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <h3>Program Al-Qur'an</h3>
            <p class="muted small">Pembelajaran membaca Al-Qur'an secara tartil dengan perbaikan makhraj dan kaidah tajwid.</p>
        </div>
        <div class="program-card">
            <div class="program-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
            <h3>Program Tahfidz</h3>
            <p class="muted small">Bimbingan setoran dan muraja'ah hafalan Al-Qur'an secara bertahap dan terarah.</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div>
            <h2>Alur Pendaftaran</h2>
            <p class="muted small" style="margin:0">Proses transparan dan ringan bagi orang tua.</p>
        </div>
    </div>
    <div class="steps">
        <div class="step">
            <div>
                <strong>Daftar &amp; Isi Formulir</strong>
                <span>Buat akun santri lalu lengkapi data diri, orang tua/wali, serta pilihan program.</span>
            </div>
        </div>
        <div class="step">
            <div>
                <strong>Review &amp; Masa Percobaan</strong>
                <span>Guru meninjau pendaftaran dan santri mengikuti masa adaptasi 1&ndash;2 bulan tanpa biaya.</span>
            </div>
        </div>
        <div class="step">
            <div>
                <strong>Keputusan Lanjut &amp; Bayar</strong>
                <span>Jika ananda betah dan lanjut, orang tua menyelesaikan biaya dan menerima struk resmi.</span>
            </div>
        </div>
    </div>
</div>
@endsection
