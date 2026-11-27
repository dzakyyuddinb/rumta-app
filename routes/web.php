<?php

use App\Http\Controllers\Admin\SantriController as AdminSantri;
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
    Route::get('/santri/{santri}', [AdminSantri::class, 'show'])->name('santri.show');
    Route::patch('/santri/{santri}/status', [AdminSantri::class, 'updateStatus'])->name('santri.status');
    Route::patch('/payments/{payment}/verify', [AdminSantri::class, 'verifyPayment'])->name('payments.verify');
});

Route::middleware(['auth', 'role:santri'])->prefix('santri')->name('santri.')->group(function () {
    Route::get('/', [SantriDashboard::class, 'index'])->name('dashboard');
    Route::get('/formulir', [SantriDashboard::class, 'editForm'])->name('formulir');
    Route::put('/formulir', [SantriDashboard::class, 'updateForm']);
    Route::post('/payments/{payment}/bukti', [SantriDashboard::class, 'uploadBukti'])->name('payments.bukti');
});
