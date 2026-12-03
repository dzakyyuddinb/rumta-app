@extends('layouts.app')
@section('title', 'Kartu Santri ' . $santri->nis)
@section('content')
    @php
        $logoFile = collect(['images/logo.jpeg', 'images/logo.jpg', 'images/logo.png'])
            ->first(fn($p) => file_exists(public_path($p)));
        $logoUrl = $logoFile ? asset($logoFile) . '?v=' . filemtime(public_path($logoFile)) : null;

        $parts = preg_split('/\s+/', trim($santri->nama_lengkap));
        $initials = strtoupper(
            mb_substr($parts[0] ?? 'S', 0, 1) .
            (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '')
        );

        $issuedDate = ($santri->nis_diterbitkan_pada ?? $santri->updated_at)->format('d M Y');

        // Pola barcode dekoratif deterministik berbasis NIS (bukan kode scan khusus).
        $hash = md5($santri->nis);
        $bars = [];
        $x = 0;
        for ($i = 0; $i < 32; $i++) {
            $val = hexdec($hash[$i]);
            $w = ($val % 3) + 1;
            $gap = (($val >> 2) % 2) + 1;
            $bars[] = [$x, $w];
            $x += $w + $gap;
        }
    @endphp

    <div class="no-print"
        style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap">
        <a class="back-link" style="margin:0" href="{{ $backUrl }}">&larr; Kembali</a>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn btn-soft btn-sm" onclick="copyNis(this)">Salin NIS</button>
            <button type="button" class="btn btn-sm" onclick="window.print()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <div class="idcard-stack">
        {{-- SISI DEPAN KARTU --}}
        <section class="idcard" aria-label="Kartu Tanda Santri - Depan">
            <div class="idcard-head">
                <div class="idcard-brand">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Logo Roudhatul Muta'alimin">
                    @endif
                    <div>
                        <div class="idcard-org">MADRASAH DINIYYAH &amp; TAHFIDZUL QUR'AN</div>
                        <div class="idcard-title">Roudhatul Muta'alimin</div>
                    </div>
                </div>
                <span class="idcard-tag">KARTU TANDA SANTRI</span>
            </div>

            <div class="idcard-body">
                <div class="idcard-profile">
                    <div class="idcard-avatar" aria-hidden="true">{{ $initials }}</div>
                    <div style="min-width:0;flex:1">
                        <div class="idcard-status-row">
                            <span class="idcard-active">SANTRI AKTIF</span>
                            <span class="idcard-prog">{{ $santri->programLabel() }}</span>
                        </div>
                        <div class="idcard-name">{{ $santri->nama_lengkap }}</div>
                        <div class="idcard-nis-box">
                            <span class="idcard-nis-label">NIS</span>
                            <strong id="nisCode">{{ $santri->nis }}</strong>
                        </div>
                    </div>
                </div>

                <dl class="idcard-grid">
                    <div>
                        <dt>Jenis Kelamin</dt>
                        <dd>{{ $santri->jenisKelaminLabel() }}</dd>
                    </div>
                    <div>
                        <dt>Tempat, Tgl Lahir</dt>
                        <dd>{{ $santri->tempat_lahir ?: '-' }}{{ $santri->tanggal_lahir ? ', ' . $santri->tanggal_lahir->format('d/m/Y') : '' }}
                        </dd>
                    </div>
                    <div>
                        <dt>Orang Tua / Wali</dt>
                        <dd>{{ $santri->nama_wali ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt>Aktif Sejak</dt>
                        <dd>{{ $issuedDate }}</dd>
                    </div>
                    <div class="full">
                        <dt>Alamat</dt>
                        <dd>{{ $santri->alamat ?: '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="idcard-foot">
                <div class="idcard-code">
                    <svg viewBox="0 0 {{ $x }} 24" height="22" aria-hidden="true">
                        @foreach($bars as [$bx, $bw])
                            <rect x="{{ $bx }}" y="0" width="{{ $bw }}" height="24" fill="#064e3b" />
                        @endforeach
                    </svg>
                    <span>{{ $santri->nis }}</span>
                </div>
                <div class="idcard-note">
                    Berlaku selama berstatus santri aktif<br>
                    <strong>Jadwal Belajar: Sore Hari</strong>
                </div>
            </div>
        </section>

        {{-- SISI BELAKANG KARTU --}}
        <section class="idcard idcard-back" aria-label="Kartu Tanda Santri - Belakang">
            <div class="idcard-back-head">
                <span>TATA TERTIB &amp; INFORMASI SANTRI</span>
                <span>{{ $santri->nis }}</span>
            </div>
            <div class="idcard-back-body">
                <ol class="idcard-rules">
                    <li>Kartu ini adalah bukti resmi keanggotaan santri aktif <strong>Madrasah Diniyyah Roudhatul
                            Muta'alimin</strong>.</li>
                    <li>Tunjukkan Nomor Identitas Santri (NIS) atau kartu ini saat kegiatan madrasah dan pembayaran SPP
                        bulanan.</li>
                    <li>Santri diharapkan hadir tepat waktu pada jadwal belajar sore hari, berpakaian rapi, serta menjaga
                        adab dan kebersihan.</li>
                    <li>Apabila berhalangan hadir atau kartu ini ditemukan pihak lain, mohon menghubungi guru / pengurus
                        madrasah.</li>
                </ol>

                <div class="idcard-back-foot">
                    <div>
                        <div class="xs muted">Kontak Madrasah</div>
                        <strong>{{ !empty($settings['wa_bendahara']) ? 'WA: ' . $settings['wa_bendahara'] : "Madrasah Diniyyah Roudhatul Muta'alimin" }}</strong>
                    </div>
                    <div style="text-align:right">
                        <div class="xs muted">Diterbitkan Elektronik</div>
                        <strong style="color:var(--em-900)">{{ $issuedDate }}</strong>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        function copyNis(btn) {
            const text = document.getElementById('nisCode')?.innerText?.trim();
            if (!text) return;
            navigator.clipboard?.writeText(text).then(() => {
                const orig = btn.innerText;
                btn.innerText = 'Tersalin!';
                setTimeout(() => btn.innerText = orig, 1800);
            });
        }
    </script>
@endsection