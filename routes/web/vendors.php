<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Marketer\BankAccountController;
use App\Http\Controllers\MarketerController;

Route::middleware(['auth'])->group(function () {
    // Marketer routes
    Route::prefix('marketer')->group(function () {
        Route::get('/dashboard', [MarketerController::class, 'dashboard'])->name('marketer.dashboard');

        // Everything below needs an approved marketer
        Route::middleware('marketer.approved')->group(function () {
        // Vendor management
        Route::get('/vendors/create', [MarketerController::class, 'createVendor'])->name('marketer.vendors.create');
        Route::post('/vendors', [MarketerController::class, 'storeVendor'])->name('marketer.vendors.store');

        // Payment routes
        Route::get('/vendors/{vendor}/payment', [MarketerController::class, 'showVendorPayment'])->name('marketer.vendors.payment');
        Route::get('/vendors/{vendor}/checkout/{plan}', [MarketerController::class, 'showCheckout'])->name('marketer.vendors.checkout');
    
    
        Route::post('/vendors/{vendor}/payment/store', [MarketerController::class, 'processVendorPayment'])->name('marketer.vendors.process-payment');
        
        Route::get('/payment/callback', [MarketerController::class, 'handlePaymentCallback'])->name('marketer.payment.callback');

        Route::get('/vendors/{vendor}', [MarketerController::class, 'showVendor'])->name('marketer.vendors.show');

        // Product management
        // The optional type picks the product or service form, product when omitted
        Route::get('/vendors/{vendor}/products/create/{type?}', [MarketerController::class, 'createProduct'])
            ->where('type', 'product|service')
            ->name('marketer.products.create');
        Route::post('/vendors/{vendor}/products', [MarketerController::class, 'storeProduct'])->name('marketer.products.store');

        // Product show and update routes (using your preferred structure)
        Route::get('/show-product/{product}', [MarketerController::class, 'showProduct'])->name('marketer.products.show');
        Route::put('/update-product/{product}', [MarketerController::class, 'updateProduct'])->name('marketer.products.update');

        // Payout bank account, verified with Paystack
        Route::get('/bank-account', [BankAccountController::class, 'edit'])->name('marketer.bank-account.edit');
        Route::post('/bank-account/resolve', [BankAccountController::class, 'resolve'])->middleware('throttle:10,1')->name('marketer.bank-account.resolve');
        Route::put('/bank-account', [BankAccountController::class, 'update'])->middleware('throttle:10,1')->name('marketer.bank-account.update');

        // Withdrawal route
        Route::post('/withdraw', [MarketerController::class, 'requestWithdrawal'])->name('marketer.withdraw.request');
        });
    });


    Route::get('/vendorslist', [MarketerController::class, 'showVendorList'])->middleware('marketer.approved')->name('marketer.vendors.index');
});
