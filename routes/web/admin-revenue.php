<?php

use App\Http\Controllers\AdminBoostController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminPaymentExportController;
use App\Http\Controllers\AdminSpotlightController;
use Illuminate\Support\Facades\Route;

// Admin views of paid placements and every payment record
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/spotlight', [AdminSpotlightController::class, 'index'])->name('spotlight.index');
    Route::get('/spotlight/{spotlight}', [AdminSpotlightController::class, 'show'])->name('spotlight.show');
    Route::get('/boosts', [AdminBoostController::class, 'index'])->name('boosts.index');
    Route::get('/boosts/{boost}', [AdminBoostController::class, 'show'])->name('boosts.show');
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    // Exports follow the filters currently applied to the payments list
    Route::get('/payments/export/csv', [AdminPaymentExportController::class, 'csv'])->name('payments.export.csv');
    Route::get('/payments/export/pdf', [AdminPaymentExportController::class, 'pdf'])->name('payments.export.pdf');

    // Declared after the exports so "export" is never read as a payment type
    Route::get('/payments/{type}/{id}', [AdminPaymentController::class, 'show'])->whereNumber('id')->name('payments.show');
    Route::post('/payments/{type}/{id}/reverify', [AdminPaymentController::class, 'reverify'])->whereNumber('id')->name('payments.reverify');
});
