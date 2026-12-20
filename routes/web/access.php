<?php

use App\Enums\AdminPermission as P;
use App\Http\Controllers\Admin\AccountPasswordController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminPasswordController;
use App\Http\Controllers\Admin\DeleteMarketerController;
use App\Http\Controllers\Admin\MarketerPayoutController;
use App\Http\Controllers\Admin\MarketerVendorExportController;
use App\Http\Controllers\Admin\MarkMarketerMonthPaidController;
use App\Http\Controllers\Admin\PaidPayoutController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\RoleMemberController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminMarketerController;
use App\Http\Controllers\AdminVendorController;
use Illuminate\Support\Facades\Route;

$can = fn (P $permission) => 'can:'.$permission->value;

// Pages shared by admins and permitted staff, 'role' checks user_type
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,staff'])->group(function () use ($can) {
    Route::get('/analytics', AdminAnalyticsController::class)->middleware($can(P::ViewAnalytics))->name('analytics');

    Route::controller(AdminVendorController::class)->prefix('vendors')->name('vendors.')->group(function () use ($can) {
        Route::middleware($can(P::ViewVendors))->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
        });
        Route::middleware($can(P::ManageVendors))->group(function () {
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::post('/{id}/approve', 'approve')->name('approve');
            Route::post('/{id}/reject', 'reject')->name('reject');
        });
    });

    Route::controller(AdminMarketerController::class)->prefix('marketers')->name('marketers.')->group(function () use ($can) {
        Route::middleware($can(P::ViewMarketers))->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/vendors/export-pdf', MarketerVendorExportController::class)->name('vendors.export-pdf');
            Route::get('/payouts', [MarketerPayoutController::class, 'index'])->name('payouts.index');
            Route::get('/payouts/export-pdf', [MarketerPayoutController::class, 'export'])->name('payouts.export');
            Route::get('/payouts/paid', [PaidPayoutController::class, 'index'])->name('payouts.paid.index');
            Route::get('/payouts/paid/export-pdf', [PaidPayoutController::class, 'export'])->name('payouts.paid.export');
            Route::get('/{marketer}', 'show')->name('show');
            Route::get('/{marketer}/certificate', 'certificate')->name('certificate');
            Route::get('/{marketer}/certificate/view', 'viewCertificate')->name('certificate.view');
        });
        Route::middleware($can(P::ManageMarketers))->group(function () {
            Route::post('/{marketer}/payouts/mark-paid', MarkMarketerMonthPaidController::class)->name('payouts.mark-paid');
            Route::post('/{marketer}/approve', 'approve')->name('approve');
            Route::post('/{marketer}/reject', 'reject')->name('reject');
            Route::delete('/{marketer}', DeleteMarketerController::class)->name('destroy');
        });
    });

    Route::controller(AdminCustomerController::class)->prefix('customers')->name('customers.')->group(function () use ($can) {
        Route::middleware($can(P::ViewCustomers))->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
        });
        Route::middleware($can(P::ManageCustomers))->group(function () {
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
        });
    });

    Route::controller(AdminController::class)->prefix('products')->name('products.')->group(function () use ($can) {
        Route::middleware($can(P::ViewProducts))->group(function () {
            Route::get('/', 'productsForApproval')->name('index');
            Route::get('/pending', 'productsForApproval')->name('pending');
        });
        Route::middleware($can(P::ApproveProducts))->group(function () {
            Route::post('/bulk-approve', 'bulkApproveProducts')->name('bulk-approve');
            Route::post('/{id}/approve', 'approveProduct')->name('approve');
        });
        Route::post('/{id}/toggle-featured', 'toggleFeatured')->middleware($can(P::ManageProducts))->name('toggle-featured');
        Route::get('/{slug}/edit', [ProductController::class, 'edit'])->middleware($can(P::ManageProducts))->name('edit');
    });
    Route::get('/getpendingproduct', [AdminController::class, 'getPendingProducts'])->middleware($can(P::ViewProducts))->name('products.pendinglist');

    Route::controller(AdminCategoryController::class)->prefix('categories')->name('categories.')->group(function () use ($can) {
        Route::get('/', 'index')->middleware($can(P::ViewCategories))->name('index');
        Route::middleware($can(P::ManageCategories))->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{category}/edit', 'edit')->name('edit');
            Route::put('/{category}', 'update')->name('update');
            Route::delete('/{category}', 'destroy')->name('destroy');
        });
    });
});

// Role Management is for full admins only
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('roles', RoleController::class)->except('show');
    Route::post('/roles/{role}/members', [RoleMemberController::class, 'store'])->name('roles.members.store');
    Route::delete('/roles/{role}/members/{user}', [RoleMemberController::class, 'destroy'])->name('roles.members.destroy');
});

// Creating admins, changing access and resetting passwords is for Super Admins only
Route::prefix('admin')->name('admin.')->middleware(['auth', 'super-admin'])->group(function () {
    Route::resource('accounts', AdminAccountController::class)->except(['show', 'destroy'])->parameters(['accounts' => 'user']);
    Route::get('/accounts/{user}/password', [AdminPasswordController::class, 'edit'])->name('accounts.password.edit');
    Route::put('/accounts/{user}/password', [AdminPasswordController::class, 'update'])->name('accounts.password.update');
});

// Only admins change their password here, role based staff (e.g. Operations Manager) cannot
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/password', [AccountPasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [AccountPasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});
