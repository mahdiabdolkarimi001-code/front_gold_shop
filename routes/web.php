<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthCheck;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\GoldController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExchangeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'username' => session('username')
    ]);
})->middleware(AuthCheck::class);

Route::middleware(['auth'])->get('/wallet', [WalletController::class, 'showWallet'])->name('wallet');

Route::middleware(['auth'])->get('/gold', [GoldController::class, 'index'])->name('gold.index');

Route::middleware('auth')->get('/api/user-profit', [GoldController::class, 'getProfit']);

Route::get('/gold-price-chart', [GoldController::class, 'getGoldPriceChart'])
    ->name('gold.price.chart');

Route::get('/deposit', [PaymentController::class, 'deposit'])->name('deposit');
Route::get('/withdraw', [PaymentController::class, 'withdraw'])->name('withdraw');

Route::get('/exchange', [ExchangeController::class, 'index'])->name('exchange.index');
