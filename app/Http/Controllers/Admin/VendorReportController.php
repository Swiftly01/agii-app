<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Reports\VendorMonthlyReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class VendorReportController extends Controller
{
    public function __invoke(Request $request, VendorMonthlyReport $report)
    {
        $data = $request->validate(['month' => ['required', 'date_format:Y-m']]);
        $month = CarbonImmutable::createFromFormat('!Y-m', $data['month']);
        $view = ['month' => $month, 'vendors' => $report->rows($month)];

        // Real download when barryvdh/laravel-dompdf is installed
        if (class_exists(Pdf::class)) {
            return Pdf::loadView('admin.reports.vendors-monthly', $view + ['printMode' => false])
                ->setPaper('a4', 'landscape')
                ->download("vendor-report-{$data['month']}.pdf");
        }

        // Otherwise open a print-ready page
        return view('admin.reports.vendors-monthly', $view + ['printMode' => true]);
    }
}
