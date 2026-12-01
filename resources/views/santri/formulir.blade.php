@extends('layouts.app')
@section('title','Formulir Pendaftaran Santri')
@section('content')
<div class="page-head">
    <h1>Formulir Data Santri</h1>
    <p>Lengkapi data di bawah ini dengan benar. Kolom bertanda <span class="req">*</span> wajib diisi.</p>
</div>

<div class="card" style="max-width:760px">
    <form method="POST" action="{{ route('santri.formulir') }}">@csrf @method('PUT')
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

        <div class="grid grid-2">
            <div class="field">
                <label>Jenis Kelamin <span class="req">*</span></label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $santri->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Pendidikan / Kelas Saat Ini</label>
                <input type="text" name="pendidikan" value="{{ old('pendidikan', $santri->pendidikan) }}" placeholder="Contoh: TK B / SD Kelas 3 (opsional)">
                @error('pendidikan')<div class="err">{{ $message }}</div>@enderror
            </div>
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
            <label>Alamat Lengkap <span class="req">*</span></label>
            <textarea name="alamat" rows="3" required placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan">{{ old('alamat', $santri->alamat) }}</textarea>
            @error('alamat')<div class="err">{{ $message }}</div>@enderror
        </div>

        <h3 class="section-title" style="margin-top:24px">B. Data Orang Tua / Wali</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Nama Orang Tua / Wali <span class="req">*</span></label>
                <input type="text" name="nama_wali" value="{{ old('nama_wali', $santri->nama_wali) }}" required>
                @error('nama_wali')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>No. WhatsApp Aktif <span class="req">*</span></label>
                <input type="text" name="no_wa" value="{{ old('no_wa', $santri->no_wa) }}" placeholder="Contoh: 081234567890" required>
                @error('no_wa')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="field">
            <label>Pekerjaan Orang Tua</label>
            <input type="text" name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $santri->pekerjaan_wali) }}" placeholder="Opsional">
            @error('pekerjaan_wali')<div class="err">{{ $message }}</div>@enderror
        </div>

        <h3 class="section-title" style="margin-top:24px">C. Program Belajar</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Pilihan Program <span class="req">*</span></label>
                <select name="program" required>
                    <option value="">-- Pilih Program --</option>
                    @foreach(\App\Models\Santri::PROGRAMS as $val => $label)
                        <option value="{{ $val }}" @selected(old('program', $santri->program) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('program')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Jadwal belajar dilaksanakan pada sore hari.</small>
            </div>
            <div class="field">
                <label>Kemampuan Awal</label>
                <input type="text" name="kemampuan_awal" value="{{ old('kemampuan_awal', $santri->kemampuan_awal) }}" placeholder="Contoh: Belum bisa / Iqro 3 / Juz 5">
                @error('kemampuan_awal')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px">
            <button class="btn">Simpan Data</button>
            <a class="btn btn-ghost" href="{{ route('santri.dashboard') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
