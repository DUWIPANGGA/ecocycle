<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\ProcessingGuideController;
use App\Http\Controllers\Api\V1\ProcessingMethodController;
use App\Http\Controllers\Api\V1\RewardController;
use App\Http\Controllers\Api\V1\ScanController;
use App\Http\Controllers\Api\V1\WasteCategoryController;
use App\Http\Controllers\Api\V1\WasteTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:auth');
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:auth');

    Route::get('waste-categories', [WasteCategoryController::class, 'index']);
    Route::get('waste-categories/{slug}', [WasteCategoryController::class, 'show']);
    Route::get('waste-types', [WasteTypeController::class, 'index']);
    Route::get('waste-types/{slug}', [WasteTypeController::class, 'show']);

    Route::get('processing-methods', [ProcessingMethodController::class, 'index']);
    Route::get('processing-methods/{slug}', [ProcessingMethodController::class, 'show']);
    Route::get('processing-guides', [ProcessingGuideController::class, 'index']);
    Route::get('processing-guides/{id}', [ProcessingGuideController::class, 'show'])->whereNumber('id');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::put('auth/profile', [AuthController::class, 'updateProfile']);
        Route::post('auth/profile/photo', [AuthController::class, 'uploadPhoto']);
        Route::get('auth/profile/photo', [AuthController::class, 'photo']);
        Route::put('auth/password', [AuthController::class, 'updatePassword']);

        Route::get('scans', [ScanController::class, 'index']);
        Route::post('scans', [ScanController::class, 'store'])->middleware('throttle:scans');
        Route::get('scans/{id}', [ScanController::class, 'show'])->whereNumber('id');
        Route::get('scans/{id}/image', [ScanController::class, 'image'])->whereNumber('id');
        Route::delete('scans/{id}', [ScanController::class, 'destroy'])->whereNumber('id');

        Route::get('dashboard/summary', [DashboardController::class, 'summary']);
        Route::get('dashboard/statistics', [DashboardController::class, 'statistics']);

        Route::get('rewards', [RewardController::class, 'index']);
        Route::get('rewards/redemptions', [RewardController::class, 'redemptions']);
        Route::post('rewards/{id}/redeem', [RewardController::class, 'redeem'])->whereNumber('id');
        Route::get('wallet/transactions', [RewardController::class, 'transactions']);
    });
});
