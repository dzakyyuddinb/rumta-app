@extends('layouts.app')
@section('title','Kelola Akun Guru')
@section('content')
<div class="page-head">
    <h1>Kelola Akun Guru &amp; Password</h1>
    <p>Tambahkan guru/admin lain untuk membantu review santri dan kelola keamanan akun Anda.</p>
</div>

<div class="grid grid-2" style="align-items:start">
    <div>
        <div class="card">
            <h3 class="section-title">Daftar Akun Guru / Admin</h3>
            <div style="display:grid;gap:10px">
                @foreach($gurus as $g)
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 14px;border-radius:var(--r-sm);border:1px solid var(--border);background:var(--bg)">
                    <div style="min-width:0">
                        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                            <strong style="font-size:14.5px">{{ $g->name }}</strong>
                            @if($g->id === auth()->id())
                                <span class="badge b-lanjut" style="font-size:11px">Anda</span>
                            @endif
                        </div>
                        <div class="xs muted" style="overflow:hidden;text-overflow:ellipsis">{{ $g->phone }}</div>
                    </div>
                    @if($g->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.guru.destroy', $g) }}">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs" onclick="return confirm('Hapus akun guru {{ $g->name }}?')">Hapus</button>
                        </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h3 class="section-title">Ganti Password Saya</h3>
            <form method="POST" action="{{ route('admin.password.update') }}">@csrf @method('PUT')
                <div class="field">
                    <label>Password Saat Ini</label>
                    <input type="password" name="current_password" required autocomplete="current-password">
                    @error('current_password')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Password Baru (min. 8 karakter)</label>
                    <input type="password" name="new_password" required autocomplete="new-password">
                    @error('new_password')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required autocomplete="new-password">
                </div>
                <button class="btn btn-block">Simpan Password Baru</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Tambah Akun Guru Baru</h3>
        <form method="POST" action="{{ route('admin.guru.store') }}">@csrf
            <div class="field">
                <label>Nama Guru <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ustadz Ahmad">
                @error('name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Nomor HP Login <span class="req">*</span></label>
                <input type="tel" inputmode="tel" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890">
                @error('phone')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Password (min. 8 karakter) <span class="req">*</span></label>
                <input type="password" name="password" required autocomplete="new-password">
                @error('password')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Konfirmasi Password <span class="req">*</span></label>
                <input type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button class="btn btn-block">Buat Akun Guru</button>
        </form>
    </div>
</div>
@endsection
