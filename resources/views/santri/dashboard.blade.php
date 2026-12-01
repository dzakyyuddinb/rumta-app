@extends('layouts.app')
@section('title','Dashboard Santri')
@section('content')
@php
    $st = $santri->status;
    $steps = ['Mendaftar', 'Review', 'Percobaan', $st === 'tidak_lanjut' ? 'Tidak lanjut' : 'Lanjut'];
    $level = ['pending' => 2, 'trial' => 3, 'lanjut' => 4, 'tidak_lanjut' => 4][$st];
@endphp
<div class="page-head">
    <h1>Assalamu'alaikum, {{ $santri->nama_panggilan ?: auth()->user()->name }}</h1>
    <p>Pantau status pendaftaran, kelengkapan data, dan pembayaran Anda di sini.</p>
</div>

@if(! $santri->isProfilLengkap())
<div class="card" style="border-color:#f59e0b;background:#fffbeb">
    <div class="card-title" style="margin-bottom:0">
        <div>
            <strong style="color:#92400e">Formulir pendaftaran belum lengkap</strong>
            <div style="font-size:14px;color:#78350f">Lengkapi data diri, orang tua/wali, dan pilihan program agar guru dapat segera mereview pendaftaran Anda.</div>
        </div>
        <a class="btn btn-gold btn-sm" href="{{ route('santri.formulir') }}">Lengkapi Sekarang</a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Status Pendaftaran</h3>
        <span class="badge b-{{ $st }}">{{ $santri->statusLabel() }}</span>
    </div>
    <div class="progress">
        @foreach($steps as $i => $label)
            <div class="{{ $i < $level ? ($st === 'tidak_lanjut' && $i === 3 ? 'stop' : 'done') : '' }}">{{ $label }}</div>
        @endforeach
    </div>

    @switch($st)
        @case('pending')
            <div class="notice">Pendaftaran Anda sedang menunggu review guru.</div>
            @break
        @case('trial')
            <div class="notice info">
                Santri sedang dalam masa percobaan{{ $santri->trial_selesai ? ' hingga ' . $santri->trial_selesai->format('d M Y') : '' }}. Belum ada pembayaran yang diperlukan.
            </div>
            @break
        @case('lanjut')
            <div class="notice ok">Alhamdulillah, santri dinyatakan lanjut belajar. Silakan cek rincian pembayaran di bawah ini.</div>
            @break
        @case('tidak_lanjut')
            <div class="notice danger">Pendaftaran tidak dilanjutkan. Jazakumullahu khairan.</div>
            @break
    @endswitch
    @if($santri->catatan_guru)
        <p style="margin:16px 0 0"><strong>Catatan guru:</strong> <em>{{ $santri->catatan_guru }}</em></p>
    @endif
</div>

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Data Santri</h3>
        <div style="display:flex;align-items:center;gap:8px">
            <span class="badge {{ $santri->isProfilLengkap() ? 'b-lanjut' : 'b-pending' }}">
                {{ $santri->isProfilLengkap() ? 'Data lengkap' : 'Belum lengkap' }}
            </span>
            <a class="btn btn-ghost btn-sm" href="{{ route('santri.formulir') }}">Ubah data</a>
        </div>
    </div>
    <dl class="kv">
        <dt>Nama lengkap</dt><dd>{{ $santri->nama_lengkap }}@if($santri->nama_panggilan) ({{ $santri->nama_panggilan }})@endif</dd>
        <dt>Jenis kelamin</dt><dd>{{ $santri->jenisKelaminLabel() }}</dd>
        <dt>TTL</dt><dd>{{ $santri->tempat_lahir ?: '-' }}{{ $santri->tanggal_lahir ? ', ' . $santri->tanggal_lahir->format('d M Y') . ' (' . $santri->umur . ' th)' : '' }}</dd>
        <dt>Program</dt><dd>{{ $santri->programLabel() }}@if($santri->kemampuan_awal) &middot; <span class="muted">{{ $santri->kemampuan_awal }}</span>@endif</dd>
        <dt>Orang tua / Wali</dt><dd>{{ $santri->nama_wali ?: '-' }}@if($santri->no_wa) &middot; {{ $santri->no_wa }}@endif</dd>
        <dt>Alamat</dt><dd>{{ $santri->alamat ?: '-' }}</dd>
    </dl>
</div>

@if($st === 'lanjut')
<div class="card">
    <h3>Pembayaran &amp; SPP</h3>

    @if(!empty($settings['bank_rekening']) || !empty($settings['instruksi_pembayaran']))
    <div class="bank-box">
        @if(!empty($settings['bank_rekening']))
            <div style="font-weight:700;color:var(--green-900);margin-bottom:4px">Rekening Transfer Yayasan</div>
            <div style="font-size:15px">
                <strong>{{ $settings['bank_nama'] ?: 'Bank' }}</strong> &middot;
                <code>{{ $settings['bank_rekening'] }}</code>
                @if(!empty($settings['bank_atas_nama'])) a.n. <strong>{{ $settings['bank_atas_nama'] }}</strong>@endif
            </div>
        @endif
        @if(!empty($settings['wa_bendahara']))
            <div style="font-size:13px;margin-top:4px">Konfirmasi Bendahara (WA): <strong>{{ $settings['wa_bendahara'] }}</strong></div>
        @endif
        @if(!empty($settings['instruksi_pembayaran']))
            <div class="muted" style="font-size:13px;margin-top:6px">{{ $settings['instruksi_pembayaran'] }}</div>
        @endif
    </div>
    @endif

    @forelse($santri->payments as $p)
        <div class="pay-item">
            <div class="card-title" style="margin-bottom:6px">
                <div>
                    <strong>{{ $p->jenisLabel() }}</strong>
                    <div style="font-size:18px;font-weight:700;color:var(--green-900)">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                </div>
                <span class="badge b-{{ $p->status }}">{{ $p->statusLabel() }}</span>
            </div>

            @if($p->status === 'ditolak')
                <div class="notice danger" style="margin:8px 0 12px">
                    <strong>Bukti transfer ditolak:</strong> {{ $p->catatan ?: 'Mohon periksa kembali bukti transfer dan unggah ulang.' }}
                </div>
            @endif

            @if($p->canUploadBukti())
                <form method="POST" action="{{ route('santri.payments.bukti', $p) }}" enctype="multipart/form-data" style="margin-top:10px">@csrf
                    <div class="field" style="margin-bottom:10px">
                        <label>Upload bukti transfer (JPG/PNG, maks 2MB)</label>
                        <input type="file" name="bukti" accept="image/*" required>
                        @error('bukti')<div class="err">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-sm">Kirim Bukti Transfer</button>
                    <span class="muted" style="font-size:13px;margin-left:8px">Atau bayar tunai langsung ke guru.</span>
                </form>
            @elseif($p->status === 'menunggu_verifikasi')
                <div class="notice info" style="margin-top:8px">
                    Bukti transfer diterima pada {{ $p->tanggal_bayar?->format('d M Y, H:i') }}. Menunggu verifikasi guru.
                    @if($p->bukti_transfer)
                        <a target="_blank" href="{{ asset('storage/'.$p->bukti_transfer) }}" style="margin-left:8px">Lihat bukti</a>
                    @endif
                </div>
            @elseif($p->isLunas())
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:8px">
                    <div class="muted" style="font-size:13px">
                        No. Struk: <strong>{{ $p->nomor_struk }}</strong> &middot;
                        Metode: {{ $p->metodeLabel() }} &middot;
                        Lunas: {{ ($p->diverifikasi_pada ?? $p->tanggal_bayar)?->format('d M Y') }}
                    </div>
                    <a class="btn btn-sm" href="{{ route('santri.payments.struk', $p) }}">Lihat / Cetak Struk</a>
                </div>
            @endif
        </div>
    @empty
        <p class="muted">Belum ada tagihan pembayaran.</p>
    @endforelse
</div>
@endif
@endsection
