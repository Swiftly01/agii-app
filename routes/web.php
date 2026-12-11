<?php

use Illuminate\Support\Facades\Route;
use App\Helpers\Routes\RouteHelper;

// routes/web.php

use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProfileController;

RouteHelper::includeRouteFiles(__DIR__ . '/web');


Route::get('/test', function () {
    return view('layout.store');
});


Route::get('/terms-and-condition', function () {
    return view('others.term');
});

Route::get('/policy', function () {
    return view('others.policy');
});

Route::get('/contact', function () {
    return view('others.contact');
});

Route::get('/about', function () {
    return view('others.about');
});

Route::get('/faq', function () {
    return view('others.faq');
});

Route::get('/affiliate', function () {
    return view('others.affiliate');
})->name('register.affiliate');


// use App\Http\Controllers\StoreController;

// Store Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');
});


Route::get('stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('stores/{slug}', [StoreController::class, 'show'])->name('stores.show');


// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/offline', function () {
    return view('offline');
});
