<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PalletTypeController;
use App\Http\Controllers\OutgoingTransactionController;
use App\Http\Controllers\ReturnTransactionController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Redirect root
Route::get('/', fn () => redirect()->route('dashboard'));

// Protected routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('customers', CustomerController::class);
    Route::resource('pallet-types', PalletTypeController::class)->names('pallet-types');

    // Transaksi
    Route::resource('outgoing', OutgoingTransactionController::class);
    Route::resource('returns', ReturnTransactionController::class);

    // AJAX endpoint untuk form return
    Route::get('/api/open-outgoings', [ReturnTransactionController::class, 'getOpenOutgoings'])
        ->name('api.open-outgoings');

    // Monitoring
    Route::get('/balance', [BalanceController::class, 'index'])->name('balance.index');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // User Management (admin only)
    Route::resource('users', UserController::class)->middleware('role:admin');

    // Audit Log (admin & supervisor)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index')->middleware('role:admin,supervisor');
    Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show')->middleware('role:admin,supervisor');
});
