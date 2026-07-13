<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Profile\DepositController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Profile\TwoFactorController;

Route::get('/', fn() => view('welcome'));

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// USER ROUTES
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::view('/profile', 'dashboard.edituser')->name('profile');
    Route::view('/treasury', 'dashboard.treasury');
    Route::view('/cards', 'dashboard.cards');
    Route::view('/revenue', 'dashboard.revenue');

    // Transactions
    Route::view('/deposit', 'transfer.deposit')->name('deposit');
    Route::view('/transfer', 'transfer.transaction')->name('transfer');

    // Deposit processing
    Route::post('/deposit', [DepositController::class, 'process'])
        ->name('deposit.process');

    // Callbacks AFTER login
    Route::get('/deposit/paystack/callback', [DepositController::class, 'callback'])
        ->name('deposit.paystack.callback');

    Route::get('/deposit/stripe/success', [DepositController::class, 'stripeSuccess'])
        ->name('deposit.stripe.success');

    // Profile
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [DashboardController::class, 'changePassword'])->name('profile.password');
    Route::post('/profile/wallet', [DashboardController::class, 'updateWallet'])->name('profile.wallet');

    // 2FA management (user already logged in)
    Route::get('/2fa/generate', [TwoFactorController::class, 'generate'])->name('2fa.generate');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');

});


//CONVERSION RATE FOR CURRENCY
Route::get('/fx/preview', function (Request $request) {

    $fx = app(\App\Services\FXService::class);

    $conversion = $fx->convert('USD', 'NGN', $request->amount);

    return response()->json([
        'ngn' => number_format($conversion['converted'], 2)
    ]);
});

// Webhooks (VERY IMPORTANT)
Route::post('/webhook/paystack', [DepositController::class, 'webhook'])
    ->name('webhook.paystack');

Route::post('/webhook/stripe', [DepositController::class, 'stripeWebhook'])
    ->name('webhook.stripe');


// 2FA login flow (user NOT fully authenticated yet)
Route::get('/2fa/login', [TwoFactorController::class, 'show2faForm'])->name('2fa.login');
Route::post('/2fa/verify', [TwoFactorController::class, 'verify2fa'])->name('2fa.verify');
Route::get('/2fa/verify', [TwoFactorController::class, 'showLogin2fa'])->name('2fa.form');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');