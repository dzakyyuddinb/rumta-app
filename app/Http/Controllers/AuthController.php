<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'phone' => User::normalizePhone((string) $request->input('phone', '')),
        ]);

        $cred = $request->validate([
            'phone' => ['required', 'digits_between:9,15'],
            'password' => ['required'],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.digits_between' => 'Masukkan nomor HP yang valid (9–15 digit angka).',
        ]);

        $loginAs = $request->input('login_as');

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()
                ->withErrors(['phone' => 'Nomor HP atau password salah.'])
                ->onlyInput('phone', 'login_as');
        }

        $user = Auth::user();

        if ($loginAs === 'guru' && ! $user->isAdmin()) {
            Auth::logout();

            return back()
                ->withErrors(['phone' => 'Akun ini terdaftar sebagai Santri. Silakan masuk melalui tab Santri.'])
                ->onlyInput('phone', 'login_as');
        }

        if ($loginAs === 'santri' && $user->isAdmin()) {
            Auth::logout();

            return back()
                ->withErrors(['phone' => 'Akun ini terdaftar sebagai Guru. Silakan masuk melalui tab Guru.'])
                ->onlyInput('phone', 'login_as');
        }

        $request->session()->regenerate();

        return redirect()->route($user->isAdmin() ? 'admin.santri.index' : 'santri.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register', [
            'pendaftaranDibuka' => Setting::isPendaftaranDibuka(),
        ]);
    }

    public function register(Request $request)
    {
        if (! Setting::isPendaftaranDibuka()) {
            return redirect()->route('register')
                ->with('err', 'Maaf, pendaftaran santri baru sedang ditutup.');
        }

        $request->merge([
            'phone' => User::normalizePhone((string) $request->input('phone', '')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'digits_between:9,15', 'unique:users,phone'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.digits_between' => 'Masukkan nomor HP yang valid (9–15 digit angka).',
            'phone.unique' => 'Nomor HP ini sudah terdaftar. Silakan masuk menggunakan akun Anda.',
        ]);

        $user = User::create($data + ['role' => 'santri']);
        Santri::create([
            'user_id' => $user->id,
            'nama_lengkap' => $data['name'],
            'no_wa' => $data['phone'],
        ]);

        Auth::login($user);

        return redirect()->route('santri.formulir')
            ->with('ok', 'Akun berhasil dibuat. Silakan lengkapi formulir pendaftaran santri.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
