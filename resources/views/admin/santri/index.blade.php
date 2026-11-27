@extends('layouts.app')
@section('title','Dashboard Guru')
@section('content')
<div class="page-head">
    <h1>Dashboard Guru</h1>
    <p>Review pendaftar dan tentukan kelanjutan santri.</p>
</div>

<div class="grid grid-4" style="margin-bottom:20px">
    <a class="stat" href="{{ route('admin.santri.index') }}"><div class="n">{{ $counts->sum() }}</div><div class="l">Total pendaftar</div></a>
    <a class="stat" href="?status=pending"><div class="n">{{ $counts['pending'] ?? 0 }}</div><div class="l">Menunggu review</div></a>
    <a class="stat" href="?status=trial"><div class="n">{{ $counts['trial'] ?? 0 }}</div><div class="l">Masa percobaan</div></a>
    <a class="stat" href="?status=lanjut"><div class="n">{{ $counts['lanjut'] ?? 0 }}</div><div class="l">Lanjut</div></a>
</div>

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Daftar Santri</h3>
        <div class="filters">
            <a class="pill {{ request('status') ? '' : 'active' }}" href="{{ route('admin.santri.index') }}">Semua</a>
            @foreach(['pending'=>'Pending','trial'=>'Percobaan','lanjut'=>'Lanjut','tidak_lanjut'=>'Tidak lanjut'] as $v=>$l)
                <a class="pill {{ request('status')===$v ? 'active' : '' }}" href="?status={{ $v }}">{{ $l }}</a>
            @endforeach
        </div>
    </div>
    <div class="table-wrap">
    <table>
        <tr><th>Nama</th><th class="hide-sm">Email</th><th>Status</th><th class="hide-sm">Tgl daftar</th><th></th></tr>
        @forelse($santris as $s)
        <tr>
            <td><strong>{{ $s->nama_lengkap }}</strong></td>
            <td class="hide-sm">{{ $s->user->email }}</td>
            <td><span class="badge b-{{ $s->status }}">{{ str_replace('_',' ',$s->status) }}</span></td>
            <td class="hide-sm">{{ $s->created_at->format('d/m/Y') }}</td>
            <td><a class="btn btn-ghost btn-sm" href="{{ route('admin.santri.show',$s) }}">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="empty">Belum ada pendaftar.</td></tr>
        @endforelse
    </table>
    </div>
    {{ $santris->links() }}
</div>
@endsection
