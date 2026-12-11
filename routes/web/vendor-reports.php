<?php

use App\Http\Controllers\Admin\VendorReportController;
use Illuminate\Support\Facades\Route;

// Separate prefix so /admin/vendors/{id} never captures it
Route::get('/admin/reports/vendors', VendorReportController::class)
    ->middleware(['auth', 'admin'])
    ->name('admin.reports.vendors');
