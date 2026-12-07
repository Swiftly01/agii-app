<?php

use App\Http\Controllers\VendorStandardPlanController;
use Illuminate\Support\Facades\Route;

// Vendors buy the 1, 3, 6 or 12 month subscription for themselves
Route::middleware(['auth', 'verified', 'role:vendor'])
    ->prefix('vendor/standard-plan')
    ->name('vendor.standard-plan.')
    ->group(function () {
        Route::get('/', [VendorStandardPlanController::class, 'index'])->name('index');
        Route::get('/checkout', [VendorStandardPlanController::class, 'checkout'])->name('checkout');
        Route::post('/pay', [VendorStandardPlanController::class, 'pay'])->name('pay');
    });
