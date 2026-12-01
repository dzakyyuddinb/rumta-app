@extends('layouts.app')
@section('title','Pengaturan Biaya & Pembayaran')
@section('content')
<div class="page-head">
    <h1>Pengaturan Biaya &amp; Pembayaran</h1>
    <p>Nominal dan informasi rekening di sini akan otomatis tampil di halaman pembayaran santri.</p>
</div>

<div class="card" style="max-width:680px">
    <form method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
        <h3 class="section-title">Nominal Biaya (Rupiah)</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Biaya Pendaftaran (Rp)</label>
                <input type="number" name="biaya_pendaftaran" min="0" step="1000" value="{{ old('biaya_pendaftaran', $settings['biaya_pendaftaran'] ?? 0) }}" required>
                @error('biaya_pendaftaran')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Otomatis dipakai saat santri diubah ke status Lanjut.</small>
            </div>
            <div class="field">
                <label>Biaya SPP Bulanan (Rp)</label>
                <input type="number" name="biaya_spp" min="0" step="1000" value="{{ old('biaya_spp', $settings['biaya_spp'] ?? 0) }}" required>
                @error('biaya_spp')<div class="err">{{ $message }}</div>@enderror
                <small class="hint">Nominal default saat guru membuat tagihan SPP bulanan.</small>
            </div>
        </div>

        <h3 class="section-title" style="margin-top:20px">Rekening Tujuan Transfer</h3>
        <div class="grid grid-2">
            <div class="field">
                <label>Nama Bank</label>
                <input type="text" name="bank_nama" value="{{ old('bank_nama', $settings['bank_nama'] ?? '') }}" placeholder="Contoh: BSI / BRI / BCA">
                @error('bank_nama')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Nomor Rekening</label>
                <input type="text" name="bank_rekening" value="{{ old('bank_rekening', $settings['bank_rekening'] ?? '') }}" placeholder="Contoh: 7123456789">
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
                <label>No. WhatsApp Bendahara / Admin</label>
                <input type="text" name="wa_bendahara" value="{{ old('wa_bendahara', $settings['wa_bendahara'] ?? '') }}" placeholder="Contoh: 081234567890">
                @error('wa_bendahara')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field">
            <label>Instruksi Pembayaran Singkat</label>
            <textarea name="instruksi_pembayaran" rows="3" placeholder="Pesan yang tampil di dashboard santri">{{ old('instruksi_pembayaran', $settings['instruksi_pembayaran'] ?? '') }}</textarea>
            @error('instruksi_pembayaran')<div class="err">{{ $message }}</div>@enderror
        </div>

        <button class="btn">Simpan Pengaturan</button>
    </form>
</div>
@endsection
