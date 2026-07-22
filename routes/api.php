<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\CartApiController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API Ready'
    ]);
});

/*
|--------------------------------------------------------------------------
| PUBLIC API
|--------------------------------------------------------------------------
*/

// PRODUCTS
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{product}', [ProductApiController::class, 'show']);

// AUTH WEBSITE
Route::post('/register', [AuthApiController::class, 'register']);

// AUTH FLUTTER (OTP)
Route::post('/register-mobile', [AuthApiController::class, 'registerMobile']);
Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);
Route::post('/resend-otp', [AuthApiController::class, 'resendOtp']);

// LOGIN
Route::post('/login', [AuthApiController::class, 'login']);


/*
|--------------------------------------------------------------------------
| AUTHENTICATED API
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // PROFILE
    Route::get('/profile', [AuthApiController::class, 'profile']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // CART
    Route::get('/cart', [CartApiController::class, 'index']);
    Route::post('/cart', [CartApiController::class, 'store']);
    Route::put('/cart/{cart}', [CartApiController::class, 'update']);
    Route::delete('/cart/{cart}', [CartApiController::class, 'destroy']);
    Route::delete('/cart', [CartApiController::class, 'clear']);

    // ORDERS
    Route::post('/checkout', [OrderApiController::class, 'checkout']);
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/orders/{order}', [OrderApiController::class, 'show']);

});