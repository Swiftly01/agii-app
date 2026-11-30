<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\PaymentListRequest;
use App\Services\Payments\PaymentCsvExport;
use App\Services\Payments\PaymentLedger;

class AdminPaymentExportController extends Controller
{
    public function __construct(
        private readonly PaymentLedger $ledger,
        private readonly PaymentCsvExport $csv,
    ) {}

    // CSV of the payments matching the current search and filters
    public function csv(PaymentListRequest $request)
    {
        return $this->csv->download(
            $this->ledger->export($request->filters()),
            'payments-' . now()->format('Y-m-d') . '.csv',
        );
    }

    // PDF of the payments matching the current search and filters
    public function pdf(PaymentListRequest $request)
    {
        $data = [
            'payments' => $this->ledger->export($request->filters())->collect(),
            'generatedAt' => now(),
            'generatedBy' => $request->user()->full_name,
        ];

        // Real PDF download when barryvdh/laravel-dompdf is installed
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.payments.pdf', $data + ['printMode' => false])
                ->setPaper('a4', 'landscape')
                ->download('payments-' . now()->format('Y-m-d') . '.pdf');
        }

        // Until the package is installed, open a print-ready page where "Save as PDF" gives the same file
        return response()->view('admin.payments.pdf', $data + ['printMode' => true]);
    }
}
