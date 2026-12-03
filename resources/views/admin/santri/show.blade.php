@extends('layouts.app')
@section('title', $santri->nama_lengkap)
@section('content')
<a class="back-link" href="{{ route('admin.santri.index') }}">&larr; Kembali ke Daftar Santri</a>

<div class="grid grid-2" style="align-items:start">
    <div>
        <div class="card">
            <div class="card-head">
                <div>
                    <h2 style="margin:0">{{ $santri->nama_lengkap }}</h2>
                    <div class="small muted">
                        {{ $santri->programLabel() }}
                        @if($santri->nama_panggilan) &middot; Panggilan: {{ $santri->nama_panggilan }}@endif
                    </div>
                    @if($santri->nis)
                        <div style="margin-top:6px"><span class="nis-chip">NIS: {{ $santri->nis }}</span></div>
                    @endif
                </div>
                <span class="badge b-{{ $santri->status }}">{{ $santri->statusLabel() }}</span>
            </div>

            @if(! $santri->isProfilLengkap())
                <div class="callout" style="margin:0 0 14px">Formulir data diri santri ini belum diisi lengkap oleh pendaftar.</div>
            @endif

            @if($santri->waLink() || $santri->hasKartuSantri())
                <div style="display:grid;gap:8px;margin-bottom:16px">
                    @if($santri->hasKartuSantri())
                        <a class="btn btn-soft btn-block" href="{{ route('admin.santri.kartu', $santri) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                            <span>Lihat / Cetak Kartu Santri</span>
                        </a>
                    @endif
                    @if($santri->waLink())
                        <a class="btn btn-wa btn-block" target="_blank" rel="noopener" href="{{ $santri->waLink() }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            <span>Hubungi Wali via WhatsApp</span>
                        </a>
                    @endif
                </div>
            @endif

            <dl class="kv">
                @if($santri->nis)
                <div class="kv-item">
                    <dt>Nomor Identitas Santri (NIS)</dt>
                    <dd>{{ $santri->nis }}</dd>
                </div>
                @endif
                <div class="kv-item">
                    <dt>No. HP Akun</dt>
                    <dd>{{ $santri->user->phone }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Jenis Kelamin</dt>
                    <dd>{{ $santri->jenisKelaminLabel() }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Tempat, Tanggal Lahir</dt>
                    <dd>
                        {{ $santri->tempat_lahir ?: '-' }}
                        @if($santri->tanggal_lahir)
                            , {{ $santri->tanggal_lahir->format('d M Y') }} ({{ $santri->umur }} th)
                        @endif
                    </dd>
                </div>
                <div class="kv-item">
                    <dt>Pendidikan</dt>
                    <dd>{{ $santri->pendidikan ?: '-' }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Program &amp; Kemampuan Awal</dt>
                    <dd>{{ $santri->programLabel() }}@if($santri->kemampuan_awal) <span class="muted">&middot; {{ $santri->kemampuan_awal }}</span>@endif</dd>
                </div>
                <div class="kv-item">
                    <dt>Orang Tua / Wali</dt>
                    <dd>{{ $santri->nama_wali ?: '-' }}@if($santri->pekerjaan_wali) <span class="muted">({{ $santri->pekerjaan_wali }})</span>@endif</dd>
                </div>
                <div class="kv-item">
                    <dt>No. WhatsApp</dt>
                    <dd>{{ $santri->no_wa ?: '-' }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Alamat</dt>
                    <dd>{{ $santri->alamat ?: '-' }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Tanggal Daftar</dt>
                    <dd>{{ $santri->created_at->format('d M Y') }}</dd>
                </div>
                <div class="kv-item">
                    <dt>Masa Percobaan</dt>
                    <dd>
                        {{ $santri->trial_mulai ? $santri->trial_mulai->format('d M Y') : '-' }}
                        s/d
                        {{ $santri->trial_selesai ? $santri->trial_selesai->format('d M Y') : '-' }}
                        @if(($days = $santri->trialDaysRemaining()) !== null)
                            <div style="margin-top:4px">
                                @if($days < 0)
                                    <span class="badge b-tidak_lanjut">Lewat {{ abs($days) }} hari</span>
                                @elseif($days <= 7)
                                    <span class="badge b-pending">Sisa {{ $days }} hari</span>
                                @endif
                            </div>
                        @endif
                    </dd>
                </div>
                @if($santri->reviewer)
                <div class="kv-item">
                    <dt>Terakhir Direview</dt>
                    <dd>{{ $santri->reviewer->name }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <div class="card">
            <h3 class="section-title">Pembayaran &amp; SPP</h3>
            @forelse($santri->payments as $p)
                <div class="pay-item">
                    <div class="card-head" style="margin-bottom:6px">
                        <div>
                            <div class="small" style="font-weight:600;color:var(--ink-2)">{{ $p->jenisLabel() }}</div>
                            <div class="pay-amount">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                        </div>
                        <span class="badge b-{{ $p->status }}">{{ $p->statusLabel() }}</span>
                    </div>

                    <div class="xs muted" style="margin-bottom:8px">
                        @if($p->metode) Metode: {{ $p->metodeLabel() }} &middot; @endif
                        @if($p->nomor_struk) Struk: <strong style="color:var(--ink)">{{ $p->nomor_struk }}</strong> &middot; @endif
                        @if($p->bukti_transfer)
                            <a target="_blank" href="{{ route('admin.payments.bukti.show', $p) }}" style="font-weight:600">Lihat bukti transfer &rarr;</a>
                        @endif
                    </div>

                    @if($p->catatan)
                        <div class="xs muted" style="margin-bottom:10px"><em>Catatan: {{ $p->catatan }}</em></div>
                    @endif

                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-start">
                        @if($p->status === 'menunggu_verifikasi')
                            <form method="POST" action="{{ route('admin.payments.verify', $p) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm">Verifikasi Lunas</button>
                            </form>
                            <details style="flex:1;min-width:160px">
                                <summary class="btn btn-danger btn-sm" style="list-style:none">Tolak Bukti</summary>
                                <form method="POST" action="{{ route('admin.payments.reject', $p) }}" style="margin-top:10px">@csrf @method('PATCH')
                                    <div class="field" style="margin-bottom:8px">
                                        <input type="text" name="catatan" required placeholder="Alasan penolakan (mis. foto buram)">
                                    </div>
                                    <button class="btn btn-danger btn-sm btn-block">Konfirmasi Tolak</button>
                                </form>
                            </details>
                        @elseif($p->canUploadBukti())
                            <form method="POST" action="{{ route('admin.payments.tunai', $p) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm" onclick="return confirm('Tandai tagihan ini lunas melalui pembayaran tunai?')">
                                    Tandai Lunas (Tunai)
                                </button>
                            </form>
                        @elseif($p->isLunas())
                            <a class="btn btn-soft btn-sm" href="{{ route('admin.payments.struk', $p) }}">Lihat / Cetak Struk</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="muted small">Belum ada tagihan. Tagihan pendaftaran otomatis dibuat saat status diubah ke <strong>Lanjut</strong>.</p>
            @endforelse

            @if($santri->status === 'lanjut')
                <hr class="divider">
                <h4 style="margin-bottom:12px;color:var(--em-900)">Catat / Buat Tagihan SPP Bulanan</h4>
                <form method="POST" action="{{ route('admin.santri.spp', $santri) }}">@csrf
                    <div class="grid grid-2">
                        <div class="field">
                            <label>Bulan SPP</label>
                            <input type="month" name="periode" value="{{ old('periode', date('Y-m')) }}" required>
                        </div>
                        <div class="field">
                            <label>Nominal (Rp)</label>
                            <input type="number" name="jumlah" min="0" step="1000" value="{{ old('jumlah', $defaultSpp) }}" required>
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div class="field">
                            <label>Status Awal</label>
                            <select name="status_awal">
                                <option value="belum_bayar">Buat tagihan (Belum bayar)</option>
                                <option value="lunas_tunai">Langsung lunas (Tunai)</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Catatan (opsional)</label>
                            <input type="text" name="catatan" placeholder="Mis. tunai ke Ust. Ahmad">
                        </div>
                    </div>
                    <button class="btn btn-soft btn-block">Tambah Tagihan SPP</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Review &amp; Keputusan Guru</h3>
        <form method="POST" action="{{ route('admin.santri.status', $santri) }}">@csrf @method('PATCH')
            <div class="field">
                <label>Status Pendaftaran</label>
                <select name="status" id="statusSelect">
                    @foreach(['pending' => 'Pending (Menunggu review)', 'trial' => 'Masa percobaan (1 bulan)', 'lanjut' => 'Lanjut (Wajib bayar)', 'tidak_lanjut' => 'Tidak lanjut'] as $v => $l)
                        <option value="{{ $v }}" @selected($santri->status === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Atur Cepat Masa Percobaan</label>
                <button type="button" class="btn btn-soft btn-sm btn-block" onclick="setTrial(1)">Mulai Hari Ini (+ 1 Bulan)</button>
            </div>

            <div class="grid grid-2">
                <div class="field">
                    <label>Mulai Percobaan</label>
                    <input type="date" id="trialMulai" name="trial_mulai" value="{{ old('trial_mulai', $santri->trial_mulai?->format('Y-m-d')) }}">
                </div>
                <div class="field">
                    <label>Selesai Percobaan</label>
                    <input type="date" id="trialSelesai" name="trial_selesai" value="{{ old('trial_selesai', $santri->trial_selesai?->format('Y-m-d')) }}">
                </div>
            </div>
            @error('trial_selesai')<div class="err" style="margin-bottom:12px">{{ $message }}</div>@enderror

            <div class="field">
                <label>Catatan Guru (tampil di dashboard santri)</label>
                <textarea name="catatan_guru" rows="4" placeholder="Mis. Ananda semangat belajar Iqro 1, lanjut ke tahap pembayaran.">{{ old('catatan_guru', $santri->catatan_guru) }}</textarea>
            </div>

            <button class="btn btn-block">Simpan Keputusan</button>
        </form>
    </div>
</div>

<script>
function setTrial(months) {
    const start = new Date();
    const end = new Date(start);
    end.setMonth(end.getMonth() + months);
    const fmt = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    document.getElementById('statusSelect').value = 'trial';
    document.getElementById('trialMulai').value = fmt(start);
    document.getElementById('trialSelesai').value = fmt(end);
}
</script>
@endsection
