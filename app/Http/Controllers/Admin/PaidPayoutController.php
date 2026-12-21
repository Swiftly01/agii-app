<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaidPayoutFilterRequest;
use App\Services\Marketer\Payouts\PaidPayoutReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PaidPayoutController extends Controller
{
    public function __construct(private readonly PaidPayoutReport $report) {}

    public function index(PaidPayoutFilterRequest $request)
    {
        return view('admin.marketers.payouts.paid.index', $this->data($request));
    }

    public function export(PaidPayoutFilterRequest $request)
    {
        $data = $this->data($request) + ['generatedBy' => $request->user()->full_name];

        $filters = $data['filters'];
        $who = $filters->marketer ? Str::slug($filters->marketer->user?->full_name ?: 'marketer') : 'all-marketers';
        $filename = "paid-payments-{$who}-" . ($filters->period?->key() ?? 'all-months') . '.pdf';

        // Real PDF download when barryvdh/laravel-dompdf is installed
        if (class_exists(Pdf::class)) {
            return Pdf::loadView('admin.marketers.payouts.paid.pdf', $data + ['printMode' => false])
                ->setPaper('a4', 'landscape')
                ->download($filename);
        }

        // Without the package, open a print-ready page instead
        return response()->view('admin.marketers.payouts.paid.pdf', $data + ['printMode' => true]);
    }

    // Shared by the page and the PDF so their figures always match
    private function data(PaidPayoutFilterRequest $request): array
    {
        $filters = $request->filters();

        return ['filters' => $filters] + $this->report->build($filters);
    }
}
