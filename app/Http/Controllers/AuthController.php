<?php

namespace App\Http\Controllers;

use App\Models\Santri;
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
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $loginAs = $request->input('login_as');

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email', 'login_as');
        }

        $user = Auth::user();

        if ($loginAs === 'guru' && ! $user->isAdmin()) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini terdaftar sebagai Santri. Silakan masuk melalui tab Santri.'])
                ->onlyInput('email', 'login_as');
        }

        if ($loginAs === 'santri' && $user->isAdmin()) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini terdaftar sebagai Guru. Silakan masuk melalui tab Guru.'])
                ->onlyInput('email', 'login_as');
        }

        $request->session()->regenerate();

        return redirect()->route($user->isAdmin() ? 'admin.santri.index' : 'santri.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data + ['role' => 'santri']);
        Santri::create(['user_id' => $user->id, 'nama_lengkap' => $data['name']]);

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
