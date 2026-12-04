@extends('layouts.app')
@section('title', 'Pendaftaran Santri Baru')
@section('content')
    @php $pendaftaranDibuka = \App\Models\Setting::isPendaftaranDibuka(); @endphp
    <section class="hero">
        <div class="hero-inner">
            @if ($pendaftaranDibuka)
                <div class="hero-pill">Pendaftaran Santri Baru Dibuka</div>
            @endif
            <div class="ayat">&#1576;&#1616;&#1587;&#1618;&#1605;&#1616; &#1575;&#1604;&#1604;&#1617;&#1614;&#1607;&#1616;
                &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1618;&#1605;&#1614;&#1606;&#1616;
                &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1616;&#1610;&#1605;&#1616;</div>
            <h1>Belajar Al-Qur'an, Iqro' &amp; Diniyyah Bersama Roudhatul Muta'alimin</h1>
            <p>Daftarkan putra-putri Anda secara online dengan mudah. Tersedia masa percobaan belajar 1 bulan.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-white"
                        href="{{ auth()->user()->isAdmin() ? route('admin.santri.index') : route('santri.dashboard') }}">Buka
                        Dashboard</a>
                @else
                    @if ($pendaftaranDibuka)
                        <a class="btn btn-white" href="{{ route('register') }}">Daftar Santri Baru</a>
                        <a class="btn btn-outline-light" href="{{ route('login') }}">Sudah Punya Akun</a>
                    @else
                        <a class="btn btn-white" href="{{ route('login') }}">Masuk ke Akun</a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-head">
            <h2>Program Belajar</h2>
        </div>
        <div class="grid grid-3">
            <div class="program-card">
                <div class="program-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                </div>
                <h3>Program Iqro'</h3>
                <p class="muted small">Pengenalan huruf hijaiyah hingga lancar membaca jilid 1 sampai 6 (hafal Juz 'Amma).
                </p>
            </div>
            <div class="program-card">
                <div class="program-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    </svg>
                </div>
                <h3>Program Al-Qur'an</h3>
                <p class="muted small">Pembelajaran membaca Al-Qur'an secara benar dengan perbaikan makhraj dan ilmu tajwid.
                </p>
            </div>
            <div class="program-card">
                <div class="program-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                </div>
                <h3>Program Diniyyah</h3>
                <p class="muted small">Pengenalan tentang ilmu alat (nahwu, shorof, tashrif), fiqih, hadits, serta bimbingan
                    membaca dan memaknai kitab gundul.</p>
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
                    <span>Guru meninjau pendaftaran dan santri mengikuti masa adaptasi 1 bulan.</span>
                </div>
            </div>
            <div class="step">
                <div>
                    <strong>Keputusan Lanjut &amp; Bayar</strong>
                    <span>Jika ananda betah dan lanjut, orang tua menyelesaikan proses pendaftaran dan mendapatkan
                        Nomor Identitas Santri (NIS) serta Kartu Santri.</span>
                </div>
            </div>
        </div>
    </div>
@endsection