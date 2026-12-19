<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CorrectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AdminEmailOtpController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Transparansi Kas Masjid
Route::middleware(['session.timeout', 'single.session'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'publicHome'])->name('public.home');
    Route::get('/transparansi/transaksi', [TransactionController::class, 'publicIndex'])->name('public.transactions.index');
    Route::get('/transparansi/transaksi/{transaction}', [TransactionController::class, 'publicShow'])->name('public.transactions.show');
    Route::get('/laporan', [ReportController::class, 'index'])->middleware('throttle:reports')->name('reports.index');
    Route::get('/laporan/export-pdf', [ReportController::class, 'exportPdf'])->middleware('throttle:reports')->name('reports.export-pdf');
    Route::get('/transaksi/{id}/bukti', [TransactionController::class, 'downloadProof'])->middleware('throttle:proof')->name('transactions.proof');
    Route::get('/transaksi/{id}/bukti-tertanda', [TransactionController::class, 'downloadProof'])
        ->middleware(['signed', 'throttle:proof'])
        ->name('transactions.proof.signed');
    Route::view('/kebijakan-privasi', 'privacy')->name('privacy');
});

// Autentikasi
Route::middleware('guest')->group(function (): void {
    // Portal lama sudah tidak dipakai; /login dialihkan ke beranda.
    Route::get('/login', [AuthController::class, 'showPortal'])->name('login');

    // Pintu masuk terpisah per role: /login/jamaah, /login/bendahara, /login/admin
    Route::get('/login/{role}', [AuthController::class, 'showRoleLogin'])
        ->whereIn('role', ['jamaah', 'bendahara', 'admin'])
        ->name('login.role');
    Route::post('/login/{role}', [AuthController::class, 'loginRole'])
        ->whereIn('role', ['jamaah', 'bendahara', 'admin'])
        ->middleware('throttle:login-ip')
        ->name('login.role.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth', 'active', 'session.timeout', 'single.session'])
    ->name('logout');

Route::post('/session/keep-alive', [SessionController::class, 'keepAlive'])
    ->middleware(['auth', 'active', 'single.session', 'throttle:session-keepalive'])
    ->name('session.keep-alive');

// OTP email khusus Administrator
Route::middleware(['auth', 'active', 'session.timeout', 'single.session'])
    ->prefix('admin/otp')->name('admin.otp.')
    ->group(function (): void {
        Route::get('/', [AdminEmailOtpController::class, 'show'])->name('challenge');
        Route::post('/verify', [AdminEmailOtpController::class, 'verify'])->middleware('throttle:two-factor')->name('verify');
        Route::post('/resend', [AdminEmailOtpController::class, 'resend'])->middleware('throttle:two-factor')->name('resend');
    });

// Role 1: Jamaah
Route::middleware(['auth', 'active', 'session.timeout', 'single.session', 'two.factor', 'role:jamaah'])
    ->prefix('jamaah')
    ->name('jamaah.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'jamaah'])->name('dashboard');
        Route::get('/transaksi', [TransactionController::class, 'publicIndex'])->name('transactions.index');
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'publicShow'])->name('transactions.show');
    });

// Role 2: Bendahara
Route::middleware(['auth', 'active', 'session.timeout', 'single.session', 'two.factor', 'role:bendahara'])
    ->prefix('bendahara')
    ->name('bendahara.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'bendahara'])->name('dashboard');
    });

// Transaksi & Koreksi bersama (Bendahara & Administrator)
Route::middleware(['auth', 'active', 'session.timeout', 'single.session', 'two.factor', 'role:bendahara,administrator'])->group(function (): void {
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/buat', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/{id}', [TransactionController::class, 'show'])->name('transactions.show')->whereNumber('id');
    Route::get('/transaksi/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');

    // Pengajuan Koreksi
    Route::get('/koreksi', [CorrectionController::class, 'index'])->name('corrections.index');
    Route::get('/transaksi/{transaction}/koreksi', [CorrectionController::class, 'create'])->name('corrections.create');
    Route::post('/transaksi/{transaction}/koreksi', [CorrectionController::class, 'store'])->name('corrections.store');

    // Manajemen Kategori (dibatasi di controller jika bendahara belum diizinkan admin)
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::patch('/kategori/{category}/toggle', [AdminController::class, 'toggleCategory'])->name('categories.toggle');
});

// Role 3: Administrator
Route::middleware(['auth', 'active', 'session.timeout', 'single.session', 'two.factor', 'role:administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Persetujuan, Penolakan, Soft Delete & Pemulihan Transaksi
        Route::post('/transaksi/{transaction}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
        Route::post('/transaksi/{transaction}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
        Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::post('/transaksi/{id}/restore', [TransactionController::class, 'restore'])->name('transactions.restore');

        // Persetujuan & Penolakan Koreksi
        Route::post('/koreksi/{correction}/approve', [CorrectionController::class, 'approve'])->name('corrections.approve');
        Route::post('/koreksi/{correction}/reject', [CorrectionController::class, 'reject'])->name('corrections.reject');

        // Manajemen Pengguna
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
        Route::post('/pengguna', [AdminController::class, 'storeUser'])->name('users.store');
        Route::patch('/pengguna/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
        Route::patch('/pengguna/{user}/toggle-active', [AdminController::class, 'toggleUserActive'])->name('users.toggle-active');

        // Audit Trail (Read-only)
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        // Konfigurasi Sistem
        Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings.index');
        Route::put('/pengaturan', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
