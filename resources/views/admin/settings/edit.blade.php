@extends('layouts.app')
@section('title','Pengaturan Pembayaran')
@section('content')
<div class="page-head">
    <h1>Pengaturan Biaya &amp; Pembayaran</h1>
    <p>Nominal dan rekening di sini otomatis tampil di dashboard santri berstatus Lanjut.</p>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" style="max-width:720px">@csrf @method('PUT')
    <div class="card">
        <h3 class="section-title">Status Pendaftaran Santri Baru</h3>
        @php $isOpen = old('pendaftaran_dibuka', $settings['pendaftaran_dibuka'] ?? '1') === '1'; @endphp
        <div class="choice-grid">
            <label class="choice">
                <input type="radio" name="pendaftaran_dibuka" value="1" @checked($isOpen)>
                <span class="choice-box">
                    <span>Dibuka</span>
                    <small>Tampilkan info &amp; tombol daftar</small>
                </span>
            </label>
            <label class="choice">
                <input type="radio" name="pendaftaran_dibuka" value="0" @checked(! $isOpen)>
                <span class="choice-box">
                    <span>Ditutup</span>
                    <small>Sembunyikan pendaftaran baru</small>
                </span>
            </label>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Nominal Biaya (Rupiah)</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Biaya Pendaftaran (Rp)</label>
                <input type="number" name="biaya_pendaftaran" inputmode="numeric" min="0" step="1000" value="{{ old('biaya_pendaftaran', $settings['biaya_pendaftaran'] ?? 0) }}" required>
                @error('biaya_pendaftaran')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Dipakai otomatis saat status santri diubah ke Lanjut.</small>
            </div>
            <div class="field">
                <label>Biaya SPP Bulanan (Rp)</label>
                <input type="number" name="biaya_spp" inputmode="numeric" min="0" step="1000" value="{{ old('biaya_spp', $settings['biaya_spp'] ?? 0) }}" required>
                @error('biaya_spp')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Nominal default saat guru membuat tagihan SPP.</small>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Rekening Transfer &amp; Instruksi</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Nama Bank</label>
                <input type="text" name="bank_nama" value="{{ old('bank_nama', $settings['bank_nama'] ?? '') }}" placeholder="Contoh: BSI / BRI / BCA">
                @error('bank_nama')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Nomor Rekening</label>
                <input type="text" name="bank_rekening" inputmode="numeric" value="{{ old('bank_rekening', $settings['bank_rekening'] ?? '') }}" placeholder="Contoh: 7123456789">
                @error('bank_rekening')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Atas Nama Rekening</label>
                <input type="text" name="bank_atas_nama" value="{{ old('bank_atas_nama', $settings['bank_atas_nama'] ?? '') }}">
                @error('bank_atas_nama')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>No. WhatsApp Bendahara</label>
                <input type="text" name="wa_bendahara" inputmode="tel" value="{{ old('wa_bendahara', $settings['wa_bendahara'] ?? '') }}" placeholder="Contoh: 081234567890">
                @error('wa_bendahara')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field" style="margin-bottom:0">
            <label>Instruksi Pembayaran Singkat</label>
            <textarea name="instruksi_pembayaran" rows="3" placeholder="Pesan yang tampil di dashboard santri">{{ old('instruksi_pembayaran', $settings['instruksi_pembayaran'] ?? '') }}</textarea>
            @error('instruksi_pembayaran')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>

    <button class="btn btn-block">Simpan Pengaturan</button>
</form>
@endsection
