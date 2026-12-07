<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentPlanController;
use App\Http\Controllers\CheckoutController;

Route::middleware(['auth', 'verified'])->group(function () {
    // Older tiered plans, closed while only the standard subscription is on sale
    Route::middleware('tiered.plans')->group(function () {
        Route::get('/vendor/plans', [PaymentPlanController::class, 'showPlans'])->name('vendor.plans');
        Route::get('/vendor/plan/{plan}/select', [PaymentPlanController::class, 'selectPlan'])->name('vendor.plan.select');
        Route::get('/vendor/checkout/{plan}', [CheckoutController::class, 'checkout'])->name('vendor.checkout');
        Route::post('/vendor/initialize-payment', [CheckoutController::class, 'initializePayment'])->name('vendor.initialize-payment');
        Route::post('/vendor/process-payment', [CheckoutController::class, 'processPayment'])->name('vendor.process-payment');
    });

    // Paystack webhook (for server-to-server notifications)
    Route::post('/payment/webhook', [CheckoutController::class, 'handleWebhook'])->name('payment.webhook');
});

// Open to guests on purpose, the payment is settled from Paystack's own record so a lost session cannot leave it pending
Route::get('/payment/callback', [CheckoutController::class, 'handleCallback'])->name('payment.callback');
