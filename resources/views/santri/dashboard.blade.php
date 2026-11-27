@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@php
    $st = $santri->status;
    $steps = ['Mendaftar', 'Review', 'Percobaan', $st==='tidak_lanjut' ? 'Tidak lanjut' : 'Lanjut'];
    $level = ['pending'=>2,'trial'=>3,'lanjut'=>4,'tidak_lanjut'=>4][$st];
@endphp
<div class="page-head">
    <h1>Assalamu'alaikum, {{ auth()->user()->name }}</h1>
    <p>Pantau status pendaftaran Anda di sini.</p>
</div>

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Status Pendaftaran</h3>
        <span class="badge b-{{ $st }}">{{ str_replace('_',' ',$st) }}</span>
    </div>
    <div class="progress">
        @foreach($steps as $i=>$label)
            <div class="{{ $i < $level ? ($st==='tidak_lanjut' && $i===3 ? 'stop' : 'done') : '' }}">{{ $label }}</div>
        @endforeach
    </div>

    @switch($st)
        @case('pending') <div class="notice">Pendaftaran Anda sedang menunggu review guru.</div> @break
        @case('trial') <div class="notice info">Santri sedang dalam masa percobaan{{ $santri->trial_selesai ? ' hingga '.$santri->trial_selesai->format('d M Y') : '' }}. Belum ada pembayaran yang diperlukan.</div> @break
        @case('lanjut') <div class="notice ok">Alhamdulillah, santri dinyatakan lanjut. Silakan selesaikan pembayaran di bawah.</div> @break
        @case('tidak_lanjut') <div class="notice danger">Pendaftaran tidak dilanjutkan. Jazakumullahu khairan.</div> @break
    @endswitch
    @if($santri->catatan_guru)<p style="margin:16px 0 0"><strong>Catatan guru:</strong> <em>{{ $santri->catatan_guru }}</em></p>@endif
</div>

<div class="card">
    <div class="card-title">
        <h3 style="margin:0">Data Santri</h3>
        <a class="btn btn-ghost btn-sm" href="{{ route('santri.formulir') }}">Lengkapi / ubah data</a>
    </div>
    <dl class="kv"><dt>Nama lengkap</dt><dd>{{ $santri->nama_lengkap }}</dd></dl>
</div>

@if($st==='lanjut')
<div class="card">
    <h3>Pembayaran</h3>
    @foreach($santri->payments as $p)
        <p>Rp {{ number_format($p->jumlah,0,',','.') }}
            <span class="badge b-{{ $p->status }}">{{ str_replace('_',' ',$p->status) }}</span></p>
        @if($p->status==='belum_bayar')
        <form method="POST" action="{{ route('santri.payments.bukti',$p) }}" enctype="multipart/form-data">@csrf
            <div class="field"><label>Upload bukti transfer (gambar, maks 2MB)</label>
                <input type="file" name="bukti" accept="image/*" required>
                @error('bukti')<div class="err">{{ $message }}</div>@enderror</div>
            <button class="btn">Kirim bukti</button>
        </form>
        @elseif($p->status==='menunggu_verifikasi')
            <div class="notice info">Bukti diterima, menunggu verifikasi guru.</div>
        @endif
    @endforeach
</div>
@endif
@endsection
