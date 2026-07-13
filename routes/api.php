<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Profile\DepositController;


// webhook (NO auth)
Route::post('/webhook/paystack', [DepositController::class, 'webhook']);