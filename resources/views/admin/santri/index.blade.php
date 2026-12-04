@extends('layouts.app')
@section('title','Dashboard Guru')
@section('content')
@php $pendaftaranDibuka = \App\Models\Setting::isPendaftaranDibuka(); @endphp
<div class="page-head" style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
    <div>
        <h1>Dashboard Guru</h1>
        <p>Review pendaftar, pantau masa percobaan 1 bulan, dan kelola pembayaran.</p>
    </div>
    <form method="POST" action="{{ route('admin.settings.toggle-pendaftaran') }}" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">@csrf @method('PATCH')
        <span class="badge {{ $pendaftaranDibuka ? 'b-lanjut' : 'b-ditolak' }}">
            Pendaftaran: {{ $pendaftaranDibuka ? 'Dibuka' : 'Ditutup' }}
        </span>
        <button type="submit" class="btn btn-sm {{ $pendaftaranDibuka ? 'btn-danger' : '' }}">
            {{ $pendaftaranDibuka ? 'Tutup Pendaftaran' : 'Buka Pendaftaran' }}
        </button>
    </form>
</div>

<div class="grid grid-4" style="margin-bottom:16px">
    <a class="stat st-em" href="{{ route('admin.santri.index') }}">
        <div class="n">{{ $counts->sum() }}</div>
        <div class="l">Total Pendaftar</div>
    </a>
    <a class="stat st-amber" href="{{ route('admin.santri.index', ['status' => 'pending']) }}">
        <div class="n">{{ $counts['pending'] ?? 0 }}</div>
        <div class="l">Menunggu Review</div>
    </a>
    <a class="stat st-blue" href="{{ route('admin.santri.index', ['status' => 'trial']) }}">
        <div class="n">{{ $counts['trial'] ?? 0 }}</div>
        <div class="l">Masa Percobaan</div>
    </a>
    <a class="stat st-em" href="{{ route('admin.santri.index', ['status' => 'lanjut']) }}">
        <div class="n">{{ $counts['lanjut'] ?? 0 }}</div>
        <div class="l">Santri Lanjut</div>
    </a>
</div>

@if($trialExpiringCount > 0)
<div class="card" style="border-color:var(--amber-bd);background:#fffbeb">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <strong style="color:var(--amber-fg);font-size:14.5px">Pengingat Masa Percobaan</strong>
            <div class="small" style="color:#78350f;margin-top:2px">
                Ada <strong>{{ $trialExpiringCount }} santri</strong> yang masa percobaannya segera selesai (&le; 7 hari) atau melewati batas.
            </div>
        </div>
        <a class="btn btn-sm" href="{{ route('admin.santri.index', ['status' => 'trial']) }}">Lihat Percobaan</a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-head">
        <h3>Daftar Santri</h3>
        <a class="btn btn-soft btn-sm" href="{{ route('admin.santri.export', request()->only('status', 'program', 'q')) }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Export CSV</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.santri.index') }}" class="toolbar">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari NIS, nama santri, wali, no. HP / WA...">
        <div class="toolbar-row">
            <select name="program" onchange="this.form.submit()" style="flex:1">
                <option value="">Semua Program</option>
                @foreach(\App\Models\Santri::PROGRAMS as $val => $label)
                    <option value="{{ $val }}" @selected(request('program') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm" type="submit">Cari</button>
            @if(request()->hasAny(['q', 'program', 'status']))
                <a class="btn btn-neutral btn-sm" href="{{ route('admin.santri.index') }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="filters">
        @php $baseQuery = request()->only('program', 'q'); @endphp
        <a class="pill {{ request('status') ? '' : 'active' }}" href="{{ route('admin.santri.index', $baseQuery) }}">Semua</a>
        @foreach(['pending' => 'Pending', 'trial' => 'Percobaan', 'lanjut' => 'Lanjut', 'tidak_lanjut' => 'Tidak lanjut'] as $v => $l)
            <a class="pill {{ request('status') === $v ? 'active' : '' }}" href="{{ route('admin.santri.index', $baseQuery + ['status' => $v]) }}">{{ $l }}</a>
        @endforeach
    </div>

    {{-- Tampilan Kartu (Default di HP) --}}
    <div class="santri-cards">
        @forelse($santris as $s)
            @php
                $daysLeft = $s->trialDaysRemaining();
                $waitingPay = $s->payments->contains('status', 'menunggu_verifikasi');
            @endphp
            <a class="santri-card" href="{{ route('admin.santri.show', $s) }}">
                <div class="santri-card-top">
                    <div style="min-width:0">
                        <strong style="font-size:15px;color:var(--ink)">{{ $s->nama_lengkap }}</strong>
                        <div class="xs muted">{{ $s->user->phone }}</div>
                    </div>
                    <span class="badge b-{{ $s->status }}">{{ $s->statusLabel() }}</span>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px">
                    @if($s->nis)
                        <span class="nis-chip">{{ $s->nis }}</span>
                    @endif
                    <span class="badge b-neutral">{{ $s->programLabel() }}</span>
                    @if(! $s->isProfilLengkap())
                        <span class="badge b-pending">Data belum lengkap</span>
                    @endif
                    @if($daysLeft !== null)
                        @if($daysLeft < 0)
                            <span class="badge b-tidak_lanjut">Lewat {{ abs($daysLeft) }} hari</span>
                        @elseif($daysLeft <= 7)
                            <span class="badge b-pending">Sisa {{ $daysLeft }} hari</span>
                        @else
                            <span class="badge b-neutral">s/d {{ $s->trial_selesai->format('d/m/Y') }}</span>
                        @endif
                    @endif
                    @if($waitingPay)
                        <span class="badge b-menunggu_verifikasi">Ada bukti transfer</span>
                    @endif
                </div>

                <div class="santri-card-meta">
                    <span>Wali: {{ $s->nama_wali ?: '-' }}</span>
                    @if($s->no_wa)<span>WA: {{ $s->no_wa }}</span>@endif
                    <span>Daftar: {{ $s->created_at->format('d/m/Y') }}</span>
                </div>
            </a>
        @empty
            <div class="empty">Tidak ada data santri yang cocok.</div>
        @endforelse
    </div>

    {{-- Tampilan Tabel (Tablet & Desktop) --}}
    <div class="desktop-table table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Santri</th>
                    <th>Program</th>
                    <th>Wali / No. WA</th>
                    <th>Status</th>
                    <th>Tgl Daftar</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($santris as $s)
                @php
                    $daysLeft = $s->trialDaysRemaining();
                    $waitingPay = $s->payments->contains('status', 'menunggu_verifikasi');
                @endphp
                <tr>
                    <td>
                        <strong>{{ $s->nama_lengkap }}</strong>
                        @if($s->nis)
                            <span class="nis-chip" style="margin-left:6px">{{ $s->nis }}</span>
                        @endif
                        @if(! $s->isProfilLengkap())
                            <span class="badge b-pending" style="margin-left:4px;font-size:11px">Belum lengkap</span>
                        @endif
                        <div class="xs muted">{{ $s->user->phone }}</div>
                    </td>
                    <td><span class="badge b-neutral">{{ $s->programLabel() }}</span></td>
                    <td>
                        <div>{{ $s->nama_wali ?: '-' }}</div>
                        @if($s->no_wa)<div class="xs muted">{{ $s->no_wa }}</div>@endif
                    </td>
                    <td>
                        <span class="badge b-{{ $s->status }}">{{ $s->statusLabel() }}</span>
                        @if($daysLeft !== null)
                            @if($daysLeft < 0)
                                <div style="margin-top:4px"><span class="badge b-tidak_lanjut" style="font-size:11px">Lewat {{ abs($daysLeft) }} hari</span></div>
                            @elseif($daysLeft <= 7)
                                <div style="margin-top:4px"><span class="badge b-pending" style="font-size:11px">Sisa {{ $daysLeft }} hari</span></div>
                            @else
                                <div class="xs muted" style="margin-top:3px">s/d {{ $s->trial_selesai->format('d/m/Y') }}</div>
                            @endif
                        @endif
                        @if($waitingPay)
                            <div style="margin-top:4px"><span class="badge b-menunggu_verifikasi" style="font-size:11px">Ada bukti transfer</span></div>
                        @endif
                    </td>
                    <td class="small muted">{{ $s->created_at->format('d/m/Y') }}</td>
                    <td style="text-align:right"><a class="btn btn-soft btn-xs" href="{{ route('admin.santri.show', $s) }}">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="empty">Tidak ada data santri yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $santris->links() }}
</div>
@endsection
