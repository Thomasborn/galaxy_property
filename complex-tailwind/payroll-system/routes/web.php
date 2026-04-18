<?php

use App\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Root route
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Laravel/UI Authentication Routes
Auth::routes(['verify' => true]);

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PayrollController::class, 'index'])->name('dashboard');
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
    Route::post('/payroll/calculate', [PayrollController::class, 'calculate'])->name('payroll.calculate');
    Route::post('/payroll', [PayrollController::class, 'store'])->name('payroll.store');
    Route::post('/payroll/{payroll}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
    Route::post('/payroll/{payroll}/reject', [PayrollController::class, 'reject'])->name('payroll.reject');
    Route::get('/payroll/{payroll}/process', [PayrollController::class, 'showProcessForm'])->name('payroll.processForm');
    Route::post('/payroll/{payroll}/process', [PayrollController::class, 'process'])->name('payroll.process');
    Route::get('/payroll/export', [PayrollController::class, 'export'])->name('payroll.export');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
