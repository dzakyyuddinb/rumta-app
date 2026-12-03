@extends('layouts.app')
@section('title', 'Struk Pembayaran ' . ($payment->nomor_struk ?? ''))
@section('content')
<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap">
    <a class="back-link" style="margin:0" href="{{ $backUrl }}">&larr; Kembali</a>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-sm" id="btnSharePdf" onclick="handleReceiptPdf('share')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            <span>Bagikan PDF</span>
        </button>
        <button type="button" class="btn btn-soft btn-sm" id="btnDownloadPdf" onclick="handleReceiptPdf('download')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Unduh PDF</span>
        </button>
        <button type="button" class="btn btn-neutral btn-sm" onclick="window.print()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            <span>Cetak</span>
        </button>
    </div>
</div>

<div id="pdfNotice" class="alert no-print" style="display:none;max-width:680px;margin:0 auto 14px"></div>

<div class="card receipt" id="receiptCard">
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
        @if($payment->santri->nis)
        <div class="kv-item"><dt>No. Identitas Santri (NIS)</dt><dd><strong>{{ $payment->santri->nis }}</strong></dd></div>
        @endif
        <div class="kv-item"><dt>Nama Santri</dt><dd>{{ $payment->santri->nama_lengkap }}</dd></div>
        <div class="kv-item"><dt>Program</dt><dd>{{ $payment->santri->programLabel() }}</dd></div>
        <div class="kv-item"><dt>Orang Tua / Wali</dt><dd>{{ $payment->santri->nama_wali ?: '-' }}</dd></div>
        <div class="kv-item"><dt>No. HP / WA</dt><dd>{{ $payment->santri->no_wa ?: $payment->santri->user->phone }}</dd></div>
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

@php
    $receiptFilename = 'Struk-' . ($payment->nomor_struk ?: $payment->id) . '.pdf';
    $receiptTitle = 'Struk Pembayaran ' . ($payment->nomor_struk ?: '');
    $receiptText = "Struk Pembayaran Lunas - Madrasah Diniyyah Roudhatul Muta'alimin\n"
        . 'No. Struk: ' . ($payment->nomor_struk ?: '-') . "\n"
        . 'Santri: ' . $payment->santri->nama_lengkap . "\n"
        . 'Pembayaran: ' . $payment->jenisLabel() . "\n"
        . 'Nominal: Rp ' . number_format($payment->jumlah, 0, ',', '.');
@endphp
<script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.14.0/dist/html2pdf.bundle.min.js" defer></script>
<script>
const RECEIPT_FILENAME = @json($receiptFilename);
const RECEIPT_TITLE = @json($receiptTitle);
const RECEIPT_TEXT = @json($receiptText);

function showPdfNotice(message, isError = false) {
    const box = document.getElementById('pdfNotice');
    box.textContent = message;
    box.className = 'alert no-print' + (isError ? ' alert-err' : '');
    box.style.display = 'flex';
}

function triggerDownload(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 4000);
}

async function handleReceiptPdf(mode) {
    const shareBtn = document.getElementById('btnSharePdf');
    const dlBtn = document.getElementById('btnDownloadPdf');
    const activeBtn = mode === 'share' ? shareBtn : dlBtn;
    const labelSpan = activeBtn.querySelector('span');
    const originalLabel = labelSpan.textContent;

    if (typeof window.html2pdf === 'undefined') {
        showPdfNotice('Library PDF belum termuat (cek koneksi internet). Dialihkan ke dialog Cetak / Simpan PDF browser.', true);
        window.print();
        return;
    }

    shareBtn.disabled = true;
    dlBtn.disabled = true;
    labelSpan.textContent = 'Menyiapkan PDF...';

    try {
        const el = document.getElementById('receiptCard');
        const blob = await window.html2pdf()
            .set({
                margin: [10, 10, 10, 10],
                filename: RECEIPT_FILENAME,
                image: { type: 'jpeg', quality: 0.96 },
                html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            })
            .from(el)
            .outputPdf('blob');

        if (mode === 'share') {
            const pdfFile = new File([blob], RECEIPT_FILENAME, { type: 'application/pdf' });
            if (navigator.canShare && navigator.canShare({ files: [pdfFile] })) {
                await navigator.share({
                    title: RECEIPT_TITLE,
                    text: RECEIPT_TEXT,
                    files: [pdfFile],
                });
                showPdfNotice('Struk PDF berhasil dibagikan.');
                return;
            }
            // Browser desktop / yang belum mendukung share file langsung -> unduh otomatis.
            triggerDownload(blob, RECEIPT_FILENAME);
            showPdfNotice('Browser ini belum mendukung bagikan file langsung. File ' + RECEIPT_FILENAME + ' sudah diunduh dan siap Anda kirimkan.');
        } else {
            triggerDownload(blob, RECEIPT_FILENAME);
            showPdfNotice('File ' + RECEIPT_FILENAME + ' berhasil diunduh.');
        }
    } catch (err) {
        if (err && err.name === 'AbortError') {
            return;
        }
        showPdfNotice('Gagal membuat PDF otomatis. Silakan gunakan tombol Cetak lalu pilih Simpan sebagai PDF.', true);
    } finally {
        shareBtn.disabled = false;
        dlBtn.disabled = false;
        labelSpan.textContent = originalLabel;
    }
}
</script>
@endsection
