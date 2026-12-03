@extends('layouts.app')
@section('title','Dashboard Santri')
@section('content')
@php
    $st = $santri->status;
    $hasKartu = $santri->hasKartuSantri();
    $steps = ['Mendaftar', 'Review', 'Percobaan', $st === 'tidak_lanjut' ? 'Tidak lanjut' : ($hasKartu ? 'Aktif' : 'Lanjut')];
    $level = ['pending' => 2, 'trial' => 3, 'lanjut' => 4, 'tidak_lanjut' => 4][$st];
@endphp

<div class="page-head">
    <h1>Assalamu'alaikum, {{ $santri->nama_panggilan ?: auth()->user()->name }}</h1>
    <p>Pantau progres pendaftaran, data santri, dan pembayaran Anda.</p>
</div>

@if($hasKartu)
<div class="nis-banner">
    <div>
        <div class="nis-label">Nomor Identitas Santri (NIS) &middot; Aktif</div>
        <div class="nis-value" id="dashNis">{{ $santri->nis }}</div>
        <div class="xs" style="color:#d1fae5;margin-top:4px">
            Diterbitkan {{ ($santri->nis_diterbitkan_pada ?? $santri->updated_at)->format('d M Y') }} &middot; Program {{ $santri->programLabel() }}
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-outline-light btn-sm" onclick="copyText('dashNis', this)">Salin NIS</button>
        <a class="btn btn-white btn-sm" href="{{ route('santri.kartu') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            <span>Kartu Santri</span>
        </a>
    </div>
</div>
@endif

@if(! $santri->isProfilLengkap())
<div class="card" style="border-color:var(--amber-bd);background:#fffbeb">
    <div style="display:flex;flex-direction:column;gap:12px">
        <div>
            <strong style="color:var(--amber-fg);font-size:15px">Formulir pendaftaran belum lengkap</strong>
            <p class="small" style="color:#78350f;margin:4px 0 0">Lengkapi data diri, orang tua/wali, dan pilihan program agar guru dapat segera mereview pendaftaran Anda.</p>
        </div>
        <div>
            <a class="btn btn-sm" href="{{ route('santri.formulir') }}">Lengkapi Formulir Sekarang</a>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-head">
        <h3>Status Pendaftaran</h3>
        <span class="badge b-{{ $st }}">{{ $santri->statusLabel() }}</span>
    </div>

    <div class="stepper">
        @foreach($steps as $i => $label)
            <div class="step-dot {{ $i < $level ? ($st === 'tidak_lanjut' && $i === 3 ? 'stop' : 'done') : '' }}">
                <div class="bar"></div>
                <span>{{ $label }}</span>
            </div>
        @endforeach
    </div>

    @switch($st)
        @case('pending')
            <div class="callout">Pendaftaran Anda sedang menunggu review dari guru. Mohon menunggu informasi selanjutnya.</div>
            @break
        @case('trial')
            <div class="callout info">
                Santri sedang dalam <strong>masa percobaan</strong>{{ $santri->trial_selesai ? ' hingga ' . $santri->trial_selesai->format('d M Y') : '' }}. Belum ada pembayaran yang diperlukan.
            </div>
            @break
        @case('lanjut')
            @if($hasKartu)
                <div class="callout ok">Alhamdulillah, pembayaran pendaftaran telah <strong>lunas</strong>. Anda resmi terdaftar sebagai santri aktif dengan NIS <strong>{{ $santri->nis }}</strong>.</div>
            @else
                <div class="callout ok">Alhamdulillah, santri dinyatakan <strong>lanjut belajar</strong>. Selesaikan pembayaran pendaftaran di bawah untuk mendapatkan <strong>NIS &amp; Kartu Santri</strong>.</div>
            @endif
            @break
        @case('tidak_lanjut')
            <div class="callout danger">Pendaftaran tidak dilanjutkan. Jazakumullahu khairan atas partisipasinya.</div>
            @break
    @endswitch

    @if($santri->catatan_guru)
        <div style="margin-top:14px;padding:12px 14px;border-radius:var(--r-sm);background:var(--bg);border:1px solid var(--border)">
            <div class="xs muted" style="font-weight:700;text-transform:uppercase;letter-spacing:.03em;margin-bottom:3px">Catatan Guru</div>
            <div class="small" style="color:var(--ink)">{{ $santri->catatan_guru }}</div>
        </div>
    @endif
</div>

@if($st === 'lanjut')
<div class="card">
    <div class="card-head">
        <h3>Pembayaran &amp; SPP</h3>
    </div>

    @if(!empty($settings['bank_rekening']) || !empty($settings['instruksi_pembayaran']))
    <div class="bank-box">
        @if(!empty($settings['bank_rekening']))
            <div class="xs" style="font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--em-800)">Rekening Transfer Madrasah Diniyyah</div>
            <div class="bank-row">
                <div>
                    <div class="small" style="font-weight:600;color:var(--ink)">{{ $settings['bank_nama'] ?: 'Bank' }}</div>
                    <div style="display:flex;align-items:center;gap:8px;margin-top:4px;flex-wrap:wrap">
                        <span class="rek-code" id="rekNumber">{{ $settings['bank_rekening'] }}</span>
                        <button type="button" class="btn btn-soft btn-xs" onclick="copyRek(this)">Salin</button>
                    </div>
                    @if(!empty($settings['bank_atas_nama']))
                        <div class="small muted" style="margin-top:4px">a.n. <strong style="color:var(--ink)">{{ $settings['bank_atas_nama'] }}</strong></div>
                    @endif
                </div>
            </div>
        @endif
        @if(!empty($settings['wa_bendahara']))
            <div class="small" style="margin-top:10px;color:var(--ink-2)">WA Bendahara: <strong>{{ $settings['wa_bendahara'] }}</strong></div>
        @endif
        @if(!empty($settings['instruksi_pembayaran']))
            <p class="xs muted" style="margin:8px 0 0">{{ $settings['instruksi_pembayaran'] }}</p>
        @endif
    </div>
    @endif

    @forelse($santri->payments as $p)
        <div class="pay-item">
            <div class="card-head" style="margin-bottom:8px">
                <div>
                    <div class="small" style="font-weight:600;color:var(--ink-2)">{{ $p->jenisLabel() }}</div>
                    <div class="pay-amount">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                </div>
                <span class="badge b-{{ $p->status }}">{{ $p->statusLabel() }}</span>
            </div>

            @if($p->status === 'ditolak')
                <div class="callout danger" style="margin:8px 0 12px">
                    <strong>Bukti transfer ditolak:</strong> {{ $p->catatan ?: 'Mohon periksa kembali bukti transfer dan unggah ulang.' }}
                </div>
            @endif

            @if($p->canUploadBukti())
                <form method="POST" action="{{ route('santri.payments.bukti', $p) }}" enctype="multipart/form-data" style="margin-top:10px">@csrf
                    <div class="field" style="margin-bottom:10px">
                        <label>Upload Bukti Transfer (JPG/PNG, maks 2MB)</label>
                        <input type="file" name="bukti" accept="image/*" required>
                        @error('bukti')<div class="err">{{ $message }}</div>@enderror
                    </div>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px">
                        <button class="btn btn-sm">Kirim Bukti Transfer</button>
                        <span class="xs muted">Atau bayar tunai langsung ke guru.</span>
                    </div>
                </form>
            @elseif($p->status === 'menunggu_verifikasi')
                <div class="callout info" style="margin-top:8px">
                    Bukti transfer diterima pada {{ $p->tanggal_bayar?->format('d M Y, H:i') }}. Menunggu verifikasi guru.
                    @if($p->bukti_transfer)
                        <div style="margin-top:6px"><a target="_blank" href="{{ route('santri.payments.bukti.show', $p) }}" style="font-weight:600">Lihat bukti terkirim &rarr;</a></div>
                    @endif
                </div>
            @elseif($p->isLunas())
                <div style="display:flex;flex-direction:column;gap:10px;margin-top:8px;padding-top:10px;border-top:1px solid var(--surface-2)">
                    <div class="xs muted">
                        Struk: <strong style="color:var(--ink)">{{ $p->nomor_struk }}</strong> &middot;
                        {{ $p->metodeLabel() }} &middot;
                        Lunas {{ ($p->diverifikasi_pada ?? $p->tanggal_bayar)?->format('d M Y') }}
                    </div>
                    <div>
                        <a class="btn btn-soft btn-sm" href="{{ route('santri.payments.struk', $p) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            <span>Lihat / Cetak Struk</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @empty
        <p class="muted small">Belum ada tagihan pembayaran.</p>
    @endforelse
</div>
@endif

<div class="card">
    <div class="card-head">
        <div>
            <h3>Data Santri</h3>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            <span class="badge {{ $santri->isProfilLengkap() ? 'b-lanjut' : 'b-pending' }}">
                {{ $santri->isProfilLengkap() ? 'Lengkap' : 'Belum lengkap' }}
            </span>
            <a class="btn btn-neutral btn-xs" href="{{ route('santri.formulir') }}">Ubah</a>
        </div>
    </div>
    <dl class="kv">
        @if($santri->nis)
        <div class="kv-item">
            <dt>Nomor Identitas Santri (NIS)</dt>
            <dd><span class="nis-chip">{{ $santri->nis }}</span></dd>
        </div>
        @endif
        <div class="kv-item">
            <dt>Nama Lengkap</dt>
            <dd>{{ $santri->nama_lengkap }}@if($santri->nama_panggilan) <span class="muted">({{ $santri->nama_panggilan }})</span>@endif</dd>
        </div>
        <div class="kv-item">
            <dt>Jenis Kelamin</dt>
            <dd>{{ $santri->jenisKelaminLabel() }}</dd>
        </div>
        <div class="kv-item">
            <dt>Tempat, Tanggal Lahir</dt>
            <dd>{{ $santri->tempat_lahir ?: '-' }}{{ $santri->tanggal_lahir ? ', ' . $santri->tanggal_lahir->format('d M Y') . ' (' . $santri->umur . ' th)' : '' }}</dd>
        </div>
        <div class="kv-item">
            <dt>Program Belajar</dt>
            <dd>{{ $santri->programLabel() }}@if($santri->kemampuan_awal) <span class="muted">&middot; {{ $santri->kemampuan_awal }}</span>@endif</dd>
        </div>
        <div class="kv-item">
            <dt>Orang Tua / Wali</dt>
            <dd>{{ $santri->nama_wali ?: '-' }}@if($santri->no_wa) <span class="muted">&middot; {{ $santri->no_wa }}</span>@endif</dd>
        </div>
        <div class="kv-item">
            <dt>Alamat</dt>
            <dd>{{ $santri->alamat ?: '-' }}</dd>
        </div>
    </dl>
</div>

<script>
function copyText(id, btn) {
    const text = document.getElementById(id)?.innerText?.trim();
    if (!text) return;
    navigator.clipboard?.writeText(text).then(() => {
        const orig = btn.innerText;
        btn.innerText = 'Tersalin!';
        setTimeout(() => btn.innerText = orig, 1800);
    });
}
function copyRek(btn) { copyText('rekNumber', btn); }
</script>
@endsection
