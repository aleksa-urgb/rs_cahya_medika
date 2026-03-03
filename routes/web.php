<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\IndicatorController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// ─── AUTH ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:6,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');

// ─── GENERAL DASHBOARD (All authenticated users) ─────────────────────────────
Route::middleware(['auth', 'check.role:superadmin,admin,user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ─── ADMIN ROUTES ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'check.role:admin,superadmin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [IndicatorController::class, 'dashboard'])->name('dashboard');

    // Indicator Data CRUD
    Route::get('/indicators', [IndicatorController::class, 'index'])->name('indicators.index');
    Route::get('/indicators/create', [IndicatorController::class, 'create'])->name('indicators.create');
    Route::post('/indicators', [IndicatorController::class, 'store'])->name('indicators.store');
    Route::get('/indicators/{indicatorData}/edit', [IndicatorController::class, 'edit'])->name('indicators.edit');
    Route::put('/indicators/{indicatorData}', [IndicatorController::class, 'update'])->name('indicators.update');
    Route::post('/indicators/{indicatorData}/submit', [IndicatorController::class, 'submit'])->name('indicators.submit');
    Route::post('/indicators/submit-period', [IndicatorController::class, 'submitPeriod'])->name('indicators.submit-period');
    Route::get('/indicators/detail/{indicator}', [IndicatorController::class, 'show'])->name('indicators.show');

    // Reports
    Route::get('/report', [IndicatorController::class, 'report'])->name('report');
});

// ─── SUPERADMIN ROUTES ────────────────────────────────────────────────────────
Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'check.role:superadmin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/create', [SuperAdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [SuperAdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users/{user}/toggle', [SuperAdminController::class, 'toggleUser'])->name('users.toggle');

    // Verification
    Route::get('/verifications', [SuperAdminController::class, 'pendingVerifications'])->name('verifications');
    Route::post('/verifications/{data}', [SuperAdminController::class, 'verify'])->name('verifications.verify');

    // Reports
    Route::get('/national-report', [SuperAdminController::class, 'nationalReport'])->name('national-report');

    // Indicator Management
    Route::get('/indicators', [SuperAdminController::class, 'indicators'])->name('indicators');
    Route::put('/indicators/{indicator}/target', [SuperAdminController::class, 'updateIndicatorTarget'])->name('indicators.update-target');

    // Audit Logs
    Route::get('/audit-logs', [SuperAdminController::class, 'auditLogs'])->name('audit-logs');
});
