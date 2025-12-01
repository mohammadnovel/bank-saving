<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [WebAuthController::class, 'loginView'])->name('login');
    Route::post('login', [WebAuthController::class, 'login'])->name('login.post');
});

use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\DepositoTypeController;
use App\Http\Controllers\Web\TransactionController;
use App\Http\Controllers\Web\ReportController;

Route::middleware('auth')->group(function () {
    Route::post('logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User CRUD
    Route::resource('users', UserController::class);

    // Account CRUD
    Route::resource('accounts', AccountController::class);

    // Deposito Type CRUD
    Route::resource('depositos', DepositoTypeController::class);

    // Transactions (Read-only)
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/annual', [ReportController::class, 'generateAnnualReport'])->name('reports.annual');
    Route::get('reports/return', [ReportController::class, 'generateReturnAnalysis'])->name('reports.return');
});
