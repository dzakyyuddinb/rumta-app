@extends('layouts.app')
@section('title',$santri->nama_lengkap)
@section('content')
<p><a href="{{ route('admin.santri.index') }}">&larr; Kembali ke daftar</a></p>
<div class="grid grid-2" style="align-items:start">
    <div>
        <div class="card">
            <div class="card-title">
                <h2 style="margin:0">{{ $santri->nama_lengkap }}</h2>
                <span class="badge b-{{ $santri->status }}">{{ str_replace('_',' ',$santri->status) }}</span>
            </div>
            <dl class="kv">
                <dt>Email</dt><dd>{{ $santri->user->email }}</dd>
                <dt>Tanggal daftar</dt><dd>{{ $santri->created_at->format('d M Y') }}</dd>
                <dt>Masa percobaan</dt>
                <dd>{{ $santri->trial_mulai ? $santri->trial_mulai->format('d M Y') : '-' }} s/d {{ $santri->trial_selesai ? $santri->trial_selesai->format('d M Y') : '-' }}</dd>
                {{-- TODO: data diri lain menyusul --}}
            </dl>
        </div>

        <div class="card">
            <h3>Pembayaran</h3>
            @forelse($santri->payments as $p)
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 0">
                    <div>Rp {{ number_format($p->jumlah,0,',','.') }}
                        <span class="badge b-{{ $p->status }}">{{ str_replace('_',' ',$p->status) }}</span>
                        @if($p->bukti_transfer) <a target="_blank" href="{{ asset('storage/'.$p->bukti_transfer) }}">Lihat bukti</a>@endif
                    </div>
                    @if($p->status==='menunggu_verifikasi')
                    <form method="POST" action="{{ route('admin.payments.verify',$p) }}">@csrf @method('PATCH')
                        <button class="btn btn-sm">Verifikasi lunas</button></form>
                    @endif
                </div>
            @empty
                <p style="color:var(--muted);margin:0">Belum ada tagihan. Tagihan dibuat saat status diubah ke "lanjut".</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <h3>Review &amp; Keputusan</h3>
        <form method="POST" action="{{ route('admin.santri.status',$santri) }}">@csrf @method('PATCH')
            <div class="field"><label>Status</label>
                <select name="status">
                    @foreach(['pending'=>'Pending','trial'=>'Masa percobaan','lanjut'=>'Lanjut (wajib bayar)','tidak_lanjut'=>'Tidak lanjut'] as $v=>$l)
                        <option value="{{ $v }}" @selected($santri->status===$v)>{{ $l }}</option>
                    @endforeach
                </select></div>
            <div class="grid grid-2">
                <div class="field"><label>Mulai percobaan</label><input type="date" name="trial_mulai" value="{{ $santri->trial_mulai?->format('Y-m-d') }}"></div>
                <div class="field"><label>Selesai percobaan</label><input type="date" name="trial_selesai" value="{{ $santri->trial_selesai?->format('Y-m-d') }}"></div>
            </div>
            @error('trial_selesai')<div class="err">{{ $message }}</div>@enderror
            <div class="field"><label>Catatan guru</label><textarea name="catatan_guru" rows="4">{{ $santri->catatan_guru }}</textarea></div>
            <button class="btn btn-block">Simpan</button>
        </form>
    </div>
</div>
@endsection
