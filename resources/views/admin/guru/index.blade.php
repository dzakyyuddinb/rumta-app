@extends('layouts.app')
@section('title','Kelola Akun Guru')
@section('content')
<div class="page-head">
    <h1>Kelola Akun Guru &amp; Password</h1>
    <p>Tambahkan akun guru/admin lain untuk membantu review santri dan ganti password Anda secara berkala.</p>
</div>

<div class="grid grid-2" style="align-items:start">
    <div>
        <div class="card">
            <h3>Daftar Akun Guru / Admin</h3>
            <div class="table-wrap">
                <table>
                    <tr><th>Nama</th><th>Email</th><th></th></tr>
                    @foreach($gurus as $g)
                    <tr>
                        <td>
                            <strong>{{ $g->name }}</strong>
                            @if($g->id === auth()->id())
                                <span class="badge b-lanjut" style="margin-left:4px;font-size:11px">Anda</span>
                            @endif
                        </td>
                        <td>{{ $g->email }}</td>
                        <td style="text-align:right">
                            @if($g->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.guru.destroy', $g) }}">@csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus akun guru {{ $g->name }}?')">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="card">
            <h3>Ganti Password Saya</h3>
            <form method="POST" action="{{ route('admin.password.update') }}">@csrf @method('PUT')
                <div class="field">
                    <label>Password Saat Ini</label>
                    <input type="password" name="current_password" required>
                    @error('current_password')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Password Baru (min. 8 karakter)</label>
                    <input type="password" name="new_password" required>
                    @error('new_password')<div class="err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required>
                </div>
                <button class="btn">Simpan Password Baru</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3>Tambah Akun Guru Baru</h3>
        <form method="POST" action="{{ route('admin.guru.store') }}">@csrf
            <div class="field">
                <label>Nama Guru</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ustadz Ahmad">
                @error('name')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Email Login</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="guru@rumta.test">
                @error('email')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Password (min. 8 karakter)</label>
                <input type="password" name="password" required>
                @error('password')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button class="btn btn-block">Buat Akun Guru</button>
        </form>
    </div>
</div>
@endsection
