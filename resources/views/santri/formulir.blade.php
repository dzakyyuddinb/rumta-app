@extends('layouts.app')
@section('title','Formulir')
@section('content')
<div class="page-head"><h1>Formulir Data Santri</h1><p>Lengkapi data berikut dengan benar.</p></div>
<div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('santri.formulir') }}">@csrf @method('PUT')
        <div class="field"><label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap',$santri->nama_lengkap) }}" required>
            @error('nama_lengkap')<div class="err">{{ $message }}</div>@enderror</div>
        {{-- TODO: field lain menyusul --}}
        <button class="btn">Simpan</button>
        <a class="btn btn-ghost" href="{{ route('santri.dashboard') }}">Batal</a>
    </form>
</div>
@endsection
