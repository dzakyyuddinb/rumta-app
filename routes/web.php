<?php

use App\Http\Controllers\Admin\GuruController as AdminGuru;
use App\Http\Controllers\Admin\SantriController as AdminSantri;
use App\Http\Controllers\Admin\SettingController as AdminSetting;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Santri\DashboardController as SantriDashboard;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome-rumta')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/santri', [AdminSantri::class, 'index'])->name('santri.index');
    Route::get('/santri/export', [AdminSantri::class, 'export'])->name('santri.export');
    Route::get('/santri/{santri}', [AdminSantri::class, 'show'])->name('santri.show');
    Route::get('/santri/{santri}/kartu', [AdminSantri::class, 'kartu'])->name('santri.kartu');
    Route::patch('/santri/{santri}/status', [AdminSantri::class, 'updateStatus'])->name('santri.status');
    Route::post('/santri/{santri}/spp', [AdminSantri::class, 'storeSpp'])->name('santri.spp');

    Route::patch('/payments/{payment}/verify', [AdminSantri::class, 'verifyPayment'])->name('payments.verify');
    Route::patch('/payments/{payment}/reject', [AdminSantri::class, 'rejectPayment'])->name('payments.reject');
    Route::patch('/payments/{payment}/tunai', [AdminSantri::class, 'markTunai'])->name('payments.tunai');
    Route::get('/payments/{payment}/bukti', [AdminSantri::class, 'showBukti'])->name('payments.bukti.show');
    Route::get('/payments/{payment}/struk', [AdminSantri::class, 'struk'])->name('payments.struk');

    Route::get('/pengaturan', [AdminSetting::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSetting::class, 'update'])->name('settings.update');
    Route::patch('/pengaturan/pendaftaran', [AdminSetting::class, 'togglePendaftaran'])->name('settings.toggle-pendaftaran');

    Route::get('/guru', [AdminGuru::class, 'index'])->name('guru.index');
    Route::post('/guru', [AdminGuru::class, 'store'])->name('guru.store');
    Route::delete('/guru/{user}', [AdminGuru::class, 'destroy'])->name('guru.destroy');
    Route::put('/password', [AdminGuru::class, 'updatePassword'])->name('password.update');
});

Route::middleware(['auth', 'role:santri'])->prefix('santri')->name('santri.')->group(function () {
    Route::get('/', [SantriDashboard::class, 'index'])->name('dashboard');
    Route::get('/formulir', [SantriDashboard::class, 'editForm'])->name('formulir');
    Route::put('/formulir', [SantriDashboard::class, 'updateForm'])->name('formulir.update');
    Route::get('/kartu', [SantriDashboard::class, 'kartu'])->name('kartu');
    Route::get('/payments/{payment}/bukti', [SantriDashboard::class, 'showBukti'])->name('payments.bukti.show');
    Route::post('/payments/{payment}/bukti', [SantriDashboard::class, 'uploadBukti'])->name('payments.bukti');
    Route::get('/payments/{payment}/struk', [SantriDashboard::class, 'struk'])->name('payments.struk');
});
