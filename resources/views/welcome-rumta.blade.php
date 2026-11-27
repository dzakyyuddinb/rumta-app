@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="ayat">&#1576;&#1616;&#1587;&#1618;&#1605;&#1616; &#1575;&#1604;&#1604;&#1617;&#1614;&#1607;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1618;&#1605;&#1614;&#1606;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1616;&#1610;&#1605;&#1616;</div>
    <h1>Pendaftaran Santri Baru</h1>
    <p>Yayasan Quran dan Iqro Roudhatul Muta'alimin. Daftarkan putra-putri Anda dan mulailah perjalanan belajar Al-Qur'an bersama kami.</p>
    <a class="btn btn-gold" href="{{ route('register') }}">Daftar Sekarang</a>
    <a class="btn btn-outline" href="{{ route('login') }}">Sudah punya akun</a>
</section>

<div class="card">
    <h2>Alur Pendaftaran</h2>
    <div class="grid steps" style="margin-top:16px">
        <div class="step"><div><strong>Buat akun &amp; isi formulir</strong><br><span style="color:var(--muted)">Daftar online dan lengkapi data santri.</span></div></div>
        <div class="step"><div><strong>Review &amp; masa percobaan</strong><br><span style="color:var(--muted)">Guru meninjau, santri mencoba belajar 1&ndash;2 bulan tanpa biaya.</span></div></div>
        <div class="step"><div><strong>Keputusan lanjut</strong><br><span style="color:var(--muted)">Jika betah dan lanjut, santri melakukan pembayaran.</span></div></div>
    </div>
</div>
@endsection
