<?php

use App\Http\Controllers\CashierQrController;
use App\Http\Controllers\CustomerHomeController;
use App\Http\Controllers\CustomerLoginController;
use App\Http\Controllers\CustomerRewardController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'))->name('home');

Route::get('/login', [CustomerLoginController::class, 'show'])->name('login');

Route::get('/cashier/qr', [CashierQrController::class, 'index'])->name('cashier.qr');

// Rewards CRUD: 7 routes named rewards.index, rewards.create, rewards.store ...
Route::prefix('cashier')->group(function () {
    Route::resource('rewards', RewardController::class);

    // Active / inactive switch in the rewards list
    Route::patch('rewards/{reward}/toggle', [RewardController::class, 'toggle'])->name('rewards.toggle');
});

Route::get('/me', [CustomerHomeController::class, 'index'])->name('customer.home');
Route::get('/me/scan', [CustomerHomeController::class, 'scan'])->name('customer.scan');
Route::post('/me/scan', [CustomerHomeController::class, 'scanStore'])->name('customer.scan.submit');

Route::get('/me/rewards/{id}', [CustomerRewardController::class, 'show'])
    ->whereNumber('id')
    ->name('customer.reward');
