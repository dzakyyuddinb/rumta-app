@extends('layouts.app')
@section('title', 'Struk Pembayaran ' . ($payment->nomor_struk ?? ''))
@section('content')
<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap">
    <a href="{{ $backUrl }}">&larr; Kembali</a>
    <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="card receipt">
    <div class="receipt-head">
        <div>
            <div class="receipt-brand">YAYASAN QURAN &amp; IQRO</div>
            <h2 style="margin:2px 0">Roudhatul Muta'alimin</h2>
            <div class="muted" style="font-size:13px">Bukti Pembayaran Resmi Santri</div>
        </div>
        <div class="receipt-stamp">LUNAS</div>
    </div>

    <div class="receipt-meta">
        <div><span class="muted">No. Struk</span><strong>{{ $payment->nomor_struk }}</strong></div>
        <div><span class="muted">Tanggal Lunas</span><strong>{{ ($payment->diverifikasi_pada ?? $payment->tanggal_bayar ?? $payment->updated_at)->format('d M Y, H:i') }} WIB</strong></div>
        <div><span class="muted">Metode</span><strong>{{ $payment->metodeLabel() }}</strong></div>
    </div>

    <h3 class="section-title" style="margin-top:20px">Data Santri</h3>
    <dl class="kv">
        <dt>Nama Santri</dt><dd><strong>{{ $payment->santri->nama_lengkap }}</strong></dd>
        <dt>Program</dt><dd>{{ $payment->santri->programLabel() }}</dd>
        <dt>Nama Wali</dt><dd>{{ $payment->santri->nama_wali ?: '-' }}</dd>
        <dt>Email Akun</dt><dd>{{ $payment->santri->user->email }}</dd>
    </dl>

    <h3 class="section-title" style="margin-top:20px">Rincian Pembayaran</h3>
    <table class="receipt-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th style="text-align:right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $payment->jenisLabel() }}</strong>
                    @if($payment->catatan)
                        <div class="muted" style="font-size:13px">{{ $payment->catatan }}</div>
                    @endif
                </td>
                <td style="text-align:right"><strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total Dibayar</strong></td>
                <td style="text-align:right;font-size:18px;color:var(--green-900)"><strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="receipt-foot">
        <div>
            <div class="muted" style="font-size:12px">Status Verifikasi</div>
            <div>Diverifikasi oleh: <strong>{{ $payment->verifier?->name ?? 'Guru / Admin Yayasan' }}</strong></div>
            @if(!empty($settings['wa_bendahara']))
                <div class="muted" style="font-size:12px;margin-top:4px">Kontak Bendahara: {{ $settings['wa_bendahara'] }}</div>
            @endif
        </div>
        <div class="muted" style="font-size:12px;text-align:right">
            Struk ini diterbitkan secara elektronik oleh<br>
            Sistem Pendaftaran Yayasan Roudhatul Muta'alimin.
        </div>
    </div>
</div>
@endsection
