<?php

use App\Http\Controllers\CashierQrController;
use App\Http\Controllers\CashierRewardController;
use App\Http\Controllers\CustomerHomeController;
use App\Http\Controllers\CustomerLoginController;
use App\Http\Controllers\CustomerRewardController;
use Illuminate\Support\Facades\Route;
 nesreen/customer-login
use App\Http\Controllers\CustomerLoginController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
});
Route::get('/customer/login', [CustomerLoginController::class, 'show'])->name('customer.login');


Route::get('/', fn () => redirect()->route('login'))->name('home');

Route::get('/login', [CustomerLoginController::class, 'show'])->name('login');

Route::get('/cashier/qr', [CashierQrController::class, 'index'])->name('cashier.qr');
Route::get('/cashier/rewards', [CashierRewardController::class, 'index'])->name('cashier.rewards');

Route::get('/me', [CustomerHomeController::class, 'index'])->name('customer.home');
Route::get('/me/scan', [CustomerHomeController::class, 'scan'])->name('customer.scan');

Route::get('/me/rewards/{id}', [CustomerRewardController::class, 'show'])
    ->whereNumber('id')
    ->name('customer.reward');
Route::post('/me/scan', [CustomerHomeController::class, 'scanStore'])->name('customer.scan.submit');
 main
