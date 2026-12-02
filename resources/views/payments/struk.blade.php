@extends('layouts.app')
@section('title', 'Struk Pembayaran ' . ($payment->nomor_struk ?? ''))
@section('content')
<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap">
    <a class="back-link" style="margin:0" href="{{ $backUrl }}">&larr; Kembali</a>
    <button type="button" class="btn btn-sm" onclick="window.print()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        <span>Cetak / Simpan PDF</span>
    </button>
</div>

<div class="card receipt">
    <div class="receipt-head">
        @php
            $receiptLogo = collect(['images/logo.jpeg', 'images/logo.jpg', 'images/logo.png'])
                ->first(fn ($p) => file_exists(public_path($p)));
        @endphp
        <div style="display:flex;align-items:center;gap:12px">
            @if($receiptLogo)
                <img class="receipt-logo" src="{{ asset($receiptLogo) }}?v={{ filemtime(public_path($receiptLogo)) }}" alt="Logo Roudhatul Muta'alimin">
            @endif
            <div>
                <div class="receipt-brand">MADRASAH DINIYYAH &amp; TAHFIDZUL QUR'AN</div>
                <h2 style="margin:2px 0">Roudhatul Muta'alimin</h2>
                <div class="muted xs">Bukti Pembayaran Resmi Santri</div>
            </div>
        </div>
        <div class="receipt-stamp">LUNAS</div>
    </div>

    <div class="receipt-meta">
        <div><span>No. Struk</span><strong>{{ $payment->nomor_struk }}</strong></div>
        <div><span>Tanggal Lunas</span><strong>{{ ($payment->diverifikasi_pada ?? $payment->tanggal_bayar ?? $payment->updated_at)->format('d M Y, H:i') }} WIB</strong></div>
        <div><span>Metode</span><strong>{{ $payment->metodeLabel() }}</strong></div>
    </div>

    <h3 class="section-title" style="margin-top:18px">Data Santri</h3>
    <dl class="kv">
        <div class="kv-item"><dt>Nama Santri</dt><dd>{{ $payment->santri->nama_lengkap }}</dd></div>
        <div class="kv-item"><dt>Program</dt><dd>{{ $payment->santri->programLabel() }}</dd></div>
        <div class="kv-item"><dt>Orang Tua / Wali</dt><dd>{{ $payment->santri->nama_wali ?: '-' }}</dd></div>
        <div class="kv-item"><dt>Email Akun</dt><dd>{{ $payment->santri->user->email }}</dd></div>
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
                        <div class="muted xs" style="margin-top:2px">{{ $payment->catatan }}</div>
                    @endif
                </td>
                <td style="text-align:right;white-space:nowrap"><strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total Dibayar</strong></td>
                <td style="text-align:right;font-family:'Poppins',sans-serif;font-size:18px;color:var(--em-900);white-space:nowrap">
                    <strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="receipt-foot">
        <div>
            <div class="muted xs">Diverifikasi oleh</div>
            <strong>{{ $payment->verifier?->name ?? 'Guru / Admin Madrasah Diniyyah' }}</strong>
            @if(!empty($settings['wa_bendahara']))
                <div class="muted xs" style="margin-top:3px">Kontak Bendahara: {{ $settings['wa_bendahara'] }}</div>
            @endif
        </div>
        <div class="muted xs">
            Struk ini diterbitkan secara elektronik oleh<br>
            Sistem Pendaftaran Madrasah Diniyyah Roudhatul Muta'alimin.
        </div>
    </div>
</div>
@endsection
