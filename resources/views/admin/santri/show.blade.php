@extends('layouts.app')
@section('title', $santri->nama_lengkap)
@section('content')
<p><a href="{{ route('admin.santri.index') }}">&larr; Kembali ke daftar santri</a></p>

<div class="grid grid-2" style="align-items:start">
    <div>
        <div class="card">
            <div class="card-title">
                <div>
                    <h2 style="margin:0">{{ $santri->nama_lengkap }}</h2>
                    @if($santri->nama_panggilan)<div class="muted" style="font-size:13px">Panggilan: {{ $santri->nama_panggilan }}</div>@endif
                </div>
                <span class="badge b-{{ $santri->status }}">{{ $santri->statusLabel() }}</span>
            </div>

            @if(! $santri->isProfilLengkap())
                <div class="notice" style="margin:0 0 14px">Formulir data diri santri ini belum diisi lengkap.</div>
            @endif

            <dl class="kv">
                <dt>Email akun</dt><dd>{{ $santri->user->email }}</dd>
                <dt>Jenis kelamin</dt><dd>{{ $santri->jenisKelaminLabel() }}</dd>
                <dt>Tempat, tgl lahir</dt>
                <dd>
                    {{ $santri->tempat_lahir ?: '-' }}
                    @if($santri->tanggal_lahir)
                        , {{ $santri->tanggal_lahir->format('d M Y') }} ({{ $santri->umur }} tahun)
                    @endif
                </dd>
                <dt>Pendidikan</dt><dd>{{ $santri->pendidikan ?: '-' }}</dd>
                <dt>Alamat</dt><dd>{{ $santri->alamat ?: '-' }}</dd>
                <dt>Program</dt><dd><strong>{{ $santri->programLabel() }}</strong></dd>
                <dt>Kemampuan awal</dt><dd>{{ $santri->kemampuan_awal ?: '-' }}</dd>
                <dt>Orang tua / Wali</dt><dd>{{ $santri->nama_wali ?: '-' }}@if($santri->pekerjaan_wali) ({{ $santri->pekerjaan_wali }})@endif</dd>
                <dt>No. WhatsApp</dt><dd>{{ $santri->no_wa ?: '-' }}</dd>
                <dt>Tanggal daftar</dt><dd>{{ $santri->created_at->format('d M Y') }}</dd>
                <dt>Masa percobaan</dt>
                <dd>
                    {{ $santri->trial_mulai ? $santri->trial_mulai->format('d M Y') : '-' }}
                    s/d
                    {{ $santri->trial_selesai ? $santri->trial_selesai->format('d M Y') : '-' }}
                    @if(($days = $santri->trialDaysRemaining()) !== null)
                        @if($days < 0)
                            <span class="badge b-tidak_lanjut" style="margin-left:6px">Lewat {{ abs($days) }} hari</span>
                        @elseif($days <= 7)
                            <span class="badge b-pending" style="margin-left:6px">Sisa {{ $days }} hari</span>
                        @endif
                    @endif
                </dd>
                @if($santri->reviewer)
                    <dt>Terakhir direview</dt><dd>{{ $santri->reviewer->name }}</dd>
                @endif
            </dl>

            @if($santri->waLink())
                <div style="margin-top:16px">
                    <a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="{{ $santri->waLink() }}">
                        Hubungi Wali via WhatsApp
                    </a>
                </div>
            @endif
        </div>

        <div class="card">
            <h3>Pembayaran &amp; SPP</h3>
            @forelse($santri->payments as $p)
                <div class="pay-item">
                    <div class="card-title" style="margin-bottom:6px">
                        <div>
                            <strong>{{ $p->jenisLabel() }}</strong>
                            <div style="font-weight:700;color:var(--green-900)">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                        </div>
                        <span class="badge b-{{ $p->status }}">{{ $p->statusLabel() }}</span>
                    </div>

                    <div class="muted" style="font-size:13px;margin-bottom:8px">
                        @if($p->metode) Metode: {{ $p->metodeLabel() }} &middot; @endif
                        @if($p->nomor_struk) Struk: <strong>{{ $p->nomor_struk }}</strong> &middot; @endif
                        @if($p->bukti_transfer)
                            <a target="_blank" href="{{ asset('storage/'.$p->bukti_transfer) }}">Lihat bukti transfer</a>
                        @endif
                    </div>

                    @if($p->catatan)
                        <div class="muted" style="font-size:13px;margin-bottom:8px"><em>Catatan: {{ $p->catatan }}</em></div>
                    @endif

                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                        @if($p->status === 'menunggu_verifikasi')
                            <form method="POST" action="{{ route('admin.payments.verify', $p) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm">Verifikasi Lunas</button>
                            </form>
                            <details>
                                <summary class="btn btn-danger btn-sm" style="list-style:none">Tolak Bukti</summary>
                                <form method="POST" action="{{ route('admin.payments.reject', $p) }}" style="margin-top:10px;min-width:240px">@csrf @method('PATCH')
                                    <div class="field" style="margin-bottom:8px">
                                        <input type="text" name="catatan" required placeholder="Alasan penolakan (mis. nominal kurang / foto buram)">
                                    </div>
                                    <button class="btn btn-danger btn-sm">Konfirmasi Tolak</button>
                                </form>
                            </details>
                        @elseif($p->canUploadBukti())
                            <form method="POST" action="{{ route('admin.payments.tunai', $p) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm" onclick="return confirm('Tandai tagihan ini lunas melalui pembayaran tunai?')">
                                    Tandai Lunas (Tunai)
                                </button>
                            </form>
                        @elseif($p->isLunas())
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.payments.struk', $p) }}">Lihat / Cetak Struk</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="muted" style="margin:0">Belum ada tagihan. Tagihan pendaftaran otomatis dibuat saat status diubah ke "Lanjut".</p>
            @endforelse

            @if($santri->status === 'lanjut')
                <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
                <h4 style="margin:0 0 10px;color:var(--green-900)">Catat / Buat Tagihan SPP Bulanan</h4>
                <form method="POST" action="{{ route('admin.santri.spp', $santri) }}">@csrf
                    <div class="grid grid-2">
                        <div class="field" style="margin-bottom:10px">
                            <label>Bulan SPP</label>
                            <input type="month" name="periode" value="{{ old('periode', date('Y-m')) }}" required>
                        </div>
                        <div class="field" style="margin-bottom:10px">
                            <label>Nominal (Rp)</label>
                            <input type="number" name="jumlah" min="0" step="1000" value="{{ old('jumlah', $defaultSpp) }}" required>
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div class="field" style="margin-bottom:10px">
                            <label>Status Awal</label>
                            <select name="status_awal">
                                <option value="belum_bayar">Buat tagihan (Belum bayar)</option>
                                <option value="lunas_tunai">Langsung lunas (Tunai)</option>
                            </select>
                        </div>
                        <div class="field" style="margin-bottom:10px">
                            <label>Catatan (opsional)</label>
                            <input type="text" name="catatan" placeholder="Mis. bayar tunai ke Ust. Ahmad">
                        </div>
                    </div>
                    <button class="btn btn-ghost btn-sm">Tambah SPP</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <h3>Review &amp; Keputusan Guru</h3>
        <form method="POST" action="{{ route('admin.santri.status', $santri) }}">@csrf @method('PATCH')
            <div class="field">
                <label>Status Pendaftaran</label>
                <select name="status" id="statusSelect">
                    @foreach(['pending' => 'Pending (Menunggu review)', 'trial' => 'Masa percobaan (1-2 bulan)', 'lanjut' => 'Lanjut (Wajib bayar)', 'tidak_lanjut' => 'Tidak lanjut'] as $v => $l)
                        <option value="{{ $v }}" @selected($santri->status === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Isi Cepat Masa Percobaan</label>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="setTrial(1)">Hari ini + 1 Bulan</button>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="setTrial(2)">Hari ini + 2 Bulan</button>
                </div>
            </div>

            <div class="grid grid-2">
                <div class="field">
                    <label>Mulai percobaan</label>
                    <input type="date" id="trialMulai" name="trial_mulai" value="{{ old('trial_mulai', $santri->trial_mulai?->format('Y-m-d')) }}">
                </div>
                <div class="field">
                    <label>Selesai percobaan</label>
                    <input type="date" id="trialSelesai" name="trial_selesai" value="{{ old('trial_selesai', $santri->trial_selesai?->format('Y-m-d')) }}">
                </div>
            </div>
            @error('trial_selesai')<div class="err">{{ $message }}</div>@enderror

            <div class="field">
                <label>Catatan guru (tampil di dashboard santri)</label>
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
