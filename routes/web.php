<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\FinancialDashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Financial Dashboard - Main dashboard 
    Route::get('dashboard', [FinancialDashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes
    Route::resource('accounts', AccountController::class);
    Route::resource('transactions', TransactionController::class);
    
    // Placeholder routes for other features
    Route::get('invoices', function () {
        return Inertia::render('invoices', ['invoices' => []]);
    })->name('invoices');
    
    Route::get('assets', function () {
        return Inertia::render('assets', ['assets' => []]);
    })->name('assets');
    
    Route::get('investments', function () {
        return Inertia::render('investments', ['investments' => []]);
    })->name('investments');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
