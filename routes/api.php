<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/register', [\App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
    
    // Protected routes
    Route::middleware(['auth:api'])->group(function () {
        // Auth
        Route::post('/logout', [\App\Http\Controllers\Api\V1\AuthController::class, 'logout']);
        Route::post('/refresh', [\App\Http\Controllers\Api\V1\AuthController::class, 'refresh']);
        Route::get('/me', [\App\Http\Controllers\Api\V1\AuthController::class, 'me']);
        
        // Assets
        Route::prefix('assets')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\V1\AssetsController::class, 'index']);
            Route::post('/deposit', [\App\Http\Controllers\Api\V1\AssetsController::class, 'deposit']);
            Route::post('/withdraw', [\App\Http\Controllers\Api\V1\AssetsController::class, 'withdraw']);
        });
        
        // Market
        Route::get('/market/pairs', [\App\Http\Controllers\Api\V1\MarketController::class, 'pairs']);
        
        // Follow
        Route::prefix('follow')->group(function () {
            Route::get('/windows', [\App\Http\Controllers\Api\V1\FollowController::class, 'windows']);
            Route::post('/orders', [\App\Http\Controllers\Api\V1\FollowController::class, 'createOrder']);
            Route::get('/orders', [\App\Http\Controllers\Api\V1\FollowController::class, 'orders']);
        });
        
        // Referral
        Route::prefix('referral')->group(function () {
            Route::get('/stats', [\App\Http\Controllers\Api\V1\ReferralController::class, 'stats']);
            Route::get('/team', [\App\Http\Controllers\Api\V1\ReferralController::class, 'team']);
            Route::get('/invite-code', [\App\Http\Controllers\Api\V1\ReferralController::class, 'inviteCode']);
        });
        
        // KYC
        Route::prefix('kyc')->group(function () {
            Route::post('/upload', [\App\Http\Controllers\Api\V1\KycController::class, 'upload']);
            Route::get('/status', [\App\Http\Controllers\Api\V1\KycController::class, 'status']);
        });
    });
});

