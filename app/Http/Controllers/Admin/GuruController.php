<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.guru.index', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'phone' => User::normalizePhone((string) $request->input('phone', '')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'digits_between:9,15', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.digits_between' => 'Masukkan nomor HP yang valid (9–15 digit angka).',
            'phone.unique' => 'Nomor HP ini sudah digunakan akun lain.',
        ]);

        User::create($data + ['role' => 'admin']);

        return back()->with('ok', 'Akun guru baru berhasil ditambahkan.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->role !== 'admin') {
            abort(404);
        }

        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Anda tidak dapat menghapus akun sendiri yang sedang digunakan.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('err', 'Minimal harus tersisa satu akun guru/admin.');
        }

        $user->delete();

        return back()->with('ok', 'Akun guru berhasil dihapus.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => $data['new_password']]);

        return back()->with('ok', 'Password Anda berhasil diperbarui.');
    }
}
