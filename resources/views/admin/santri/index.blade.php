@extends('layouts.app')
@section('title','Dashboard Guru')
@section('content')
<div class="page-head">
    <h1>Dashboard Guru</h1>
    <p>Review pendaftar, pantau masa percobaan 1&ndash;2 bulan, dan kelola pembayaran santri.</p>
</div>

<div class="grid grid-4" style="margin-bottom:20px">
    <a class="stat" href="{{ route('admin.santri.index') }}"><div class="n">{{ $counts->sum() }}</div><div class="l">Total pendaftar</div></a>
    <a class="stat" href="{{ route('admin.santri.index', ['status' => 'pending']) }}"><div class="n">{{ $counts['pending'] ?? 0 }}</div><div class="l">Menunggu review</div></a>
    <a class="stat" href="{{ route('admin.santri.index', ['status' => 'trial']) }}"><div class="n">{{ $counts['trial'] ?? 0 }}</div><div class="l">Masa percobaan</div></a>
    <a class="stat" href="{{ route('admin.santri.index', ['status' => 'lanjut']) }}"><div class="n">{{ $counts['lanjut'] ?? 0 }}</div><div class="l">Santri lanjut</div></a>
</div>

@if($trialExpiringCount > 0)
<div class="card" style="border-color:#f59e0b;background:#fffbeb">
    <div class="card-title" style="margin-bottom:0">
        <div>
            <strong style="color:#92400e">Pengingat Masa Percobaan</strong>
            <div style="font-size:14px;color:#78350f">Ada <strong>{{ $trialExpiringCount }} santri</strong> yang masa percobaannya segera selesai (&le; 7 hari) atau sudah melewati batas.</div>
        </div>
        <a class="btn btn-gold btn-sm" href="{{ route('admin.santri.index', ['status' => 'trial']) }}">Lihat Santri Percobaan</a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Daftar Santri</h3>
        <a class="btn btn-ghost btn-sm" href="{{ route('admin.santri.export', request()->only('status', 'program', 'q')) }}">
            &darr; Export CSV (Excel)
        </a>
    </div>

    <form method="GET" action="{{ route('admin.santri.index') }}" class="toolbar">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama santri, wali, no. WA, atau email...">
        <select name="program" onchange="this.form.submit()">
            <option value="">Semua Program</option>
            @foreach(\App\Models\Santri::PROGRAMS as $val => $label)
                <option value="{{ $val }}" @selected(request('program') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm" type="submit">Cari</button>
        @if(request()->hasAny(['q', 'program', 'status']))
            <a class="btn btn-ghost btn-sm" href="{{ route('admin.santri.index') }}">Reset</a>
        @endif
    </form>

    <div class="filters" style="margin-bottom:16px">
        @php $baseQuery = request()->only('program', 'q'); @endphp
        <a class="pill {{ request('status') ? '' : 'active' }}" href="{{ route('admin.santri.index', $baseQuery) }}">Semua</a>
        @foreach(['pending' => 'Pending', 'trial' => 'Percobaan', 'lanjut' => 'Lanjut', 'tidak_lanjut' => 'Tidak lanjut'] as $v => $l)
            <a class="pill {{ request('status') === $v ? 'active' : '' }}" href="{{ route('admin.santri.index', $baseQuery + ['status' => $v]) }}">{{ $l }}</a>
        @endforeach
    </div>

    <div class="table-wrap">
    <table>
        <tr>
            <th>Santri</th>
            <th class="hide-sm">Program</th>
            <th class="hide-sm">Wali / No. WA</th>
            <th>Status</th>
            <th class="hide-sm">Tgl Daftar</th>
            <th></th>
        </tr>
        @forelse($santris as $s)
        @php
            $daysLeft = $s->trialDaysRemaining();
            $waitingPay = $s->payments->contains('status', 'menunggu_verifikasi');
        @endphp
        <tr>
            <td>
                <strong>{{ $s->nama_lengkap }}</strong>
                @if(! $s->isProfilLengkap())
                    <span class="badge b-pending" style="margin-left:4px;font-size:11px">Belum lengkap</span>
                @endif
                <div class="muted" style="font-size:12px">{{ $s->user->email }}</div>
            </td>
            <td class="hide-sm">{{ $s->programLabel() }}</td>
            <td class="hide-sm">
                <div>{{ $s->nama_wali ?: '-' }}</div>
                @if($s->no_wa)<div class="muted" style="font-size:12px">{{ $s->no_wa }}</div>@endif
            </td>
            <td>
                <span class="badge b-{{ $s->status }}">{{ $s->statusLabel() }}</span>
                @if($daysLeft !== null)
                    @if($daysLeft < 0)
                        <div style="margin-top:4px"><span class="badge b-tidak_lanjut" style="font-size:11px">Lewat {{ abs($daysLeft) }} hari</span></div>
                    @elseif($daysLeft <= 7)
                        <div style="margin-top:4px"><span class="badge b-pending" style="font-size:11px">Sisa {{ $daysLeft }} hari</span></div>
                    @else
                        <div class="muted" style="font-size:12px;margin-top:2px">s/d {{ $s->trial_selesai->format('d/m/Y') }}</div>
                    @endif
                @endif
                @if($waitingPay)
                    <div style="margin-top:4px"><span class="badge b-menunggu_verifikasi" style="font-size:11px">Ada bukti transfer</span></div>
                @endif
            </td>
            <td class="hide-sm">{{ $s->created_at->format('d/m/Y') }}</td>
            <td><a class="btn btn-ghost btn-sm" href="{{ route('admin.santri.show', $s) }}">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="6" class="empty">Tidak ada data santri yang cocok.</td></tr>
        @endforelse
    </table>
    </div>
    {{ $santris->links() }}
</div>
@endsection
