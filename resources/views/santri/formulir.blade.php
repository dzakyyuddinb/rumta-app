@extends('layouts.app')
@section('title','Formulir Data Santri')
@section('content')
<a class="back-link" href="{{ route('santri.dashboard') }}">&larr; Kembali ke Dashboard</a>

<div class="page-head">
    <h1>Formulir Pendaftaran Santri</h1>
    <p>Lengkapi data di bawah ini dengan benar. Kolom bertanda <span class="req">*</span> wajib diisi.</p>
</div>

<form method="POST" action="{{ route('santri.formulir.update') }}" style="max-width:760px">@csrf @method('PUT')
    <div class="card">
        <h3 class="section-title">A. Data Diri Santri</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}" required>
                @error('nama_lengkap')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Nama Panggilan</label>
                <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $santri->nama_panggilan) }}" placeholder="Opsional">
                @error('nama_panggilan')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field">
            <label>Jenis Kelamin <span class="req">*</span></label>
            <div class="choice-grid">
                <label class="choice">
                    <input type="radio" name="jenis_kelamin" value="L" @checked(old('jenis_kelamin', $santri->jenis_kelamin) === 'L') required>
                    <span class="choice-box">Laki-laki</span>
                </label>
                <label class="choice">
                    <input type="radio" name="jenis_kelamin" value="P" @checked(old('jenis_kelamin', $santri->jenis_kelamin) === 'P') required>
                    <span class="choice-box">Perempuan</span>
                </label>
            </div>
            @error('jenis_kelamin')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="grid grid-2">
            <div class="field">
                <label>Tempat Lahir <span class="req">*</span></label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}" required>
                @error('tempat_lahir')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Tanggal Lahir <span class="req">*</span></label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $santri->tanggal_lahir?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                @error('tanggal_lahir')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field">
            <label>Pendidikan / Kelas Saat Ini</label>
            <input type="text" name="pendidikan" value="{{ old('pendidikan', $santri->pendidikan) }}" placeholder="Contoh: TK B / SD Kelas 3 (opsional)">
            @error('pendidikan')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field" style="margin-bottom:0">
            <label>Alamat Lengkap <span class="req">*</span></label>
            <textarea name="alamat" rows="3" required placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan">{{ old('alamat', $santri->alamat) }}</textarea>
            @error('alamat')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">B. Data Orang Tua / Wali</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Nama Orang Tua / Wali <span class="req">*</span></label>
                <input type="text" name="nama_wali" value="{{ old('nama_wali', $santri->nama_wali) }}" required>
                @error('nama_wali')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>No. WhatsApp Aktif <span class="req">*</span></label>
                <input type="text" name="no_wa" inputmode="tel" value="{{ old('no_wa', $santri->no_wa) }}" placeholder="Contoh: 081234567890" required>
                @error('no_wa')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="field" style="margin-bottom:0">
            <label>Pekerjaan Orang Tua</label>
            <input type="text" name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $santri->pekerjaan_wali) }}" placeholder="Opsional">
            @error('pekerjaan_wali')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">C. Program Belajar</h3>
        <div class="field">
            <label>Pilihan Program <span class="req">*</span></label>
            <div class="choice-grid cols-3">
                @foreach(\App\Models\Santri::PROGRAMS as $val => $label)
                <label class="choice">
                    <input type="radio" name="program" value="{{ $val }}" @checked(old('program', $santri->program) === $val) required>
                    <span class="choice-box">{{ $label }}</span>
                </label>
                @endforeach
            </div>
            @error('program')<div class="err">{{ $message }}</div>@enderror
            <small class="hint">Jadwal belajar dilaksanakan pada sore hari.</small>
        </div>

        <div class="field" style="margin-bottom:0">
            <label>Kemampuan Awal</label>
            <input type="text" name="kemampuan_awal" value="{{ old('kemampuan_awal', $santri->kemampuan_awal) }}" placeholder="Contoh: Belum bisa / Iqro 3 / Juz 5 (opsional)">
            @error('kemampuan_awal')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn" style="flex:1">Simpan Data Santri</button>
        <a class="btn btn-neutral" href="{{ route('santri.dashboard') }}">Batal</a>
    </div>
</form>
@endsection
