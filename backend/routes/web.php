<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProcessingGuideController;
use App\Http\Controllers\Admin\ProcessingMethodController;
use App\Http\Controllers\Admin\ScanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WasteCategoryController;
use App\Http\Controllers\Admin\WasteProcessingRuleController;
use App\Http\Controllers\Admin\WasteTypeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class)->only(['index', 'update', 'destroy']);
        Route::resource('waste-categories', WasteCategoryController::class)->except(['show']);
        Route::resource('waste-types', WasteTypeController::class)->except(['show']);
        Route::resource('processing-methods', ProcessingMethodController::class)->except(['show']);
        Route::resource('processing-guides', ProcessingGuideController::class)->except(['show']);
        Route::resource('waste-processing-rules', WasteProcessingRuleController::class)->except(['show']);

        Route::get('scans', [ScanController::class, 'index'])->name('scans.index');
        Route::get('scans/{scan}', [ScanController::class, 'show'])->name('scans.show');
        Route::get('scans/{scan}/image', [ScanController::class, 'image'])->name('scans.image');
        Route::post('scans/{scan}/retry', [ScanController::class, 'retry'])->name('scans.retry');
    });
});
