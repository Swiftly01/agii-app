<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarketerPayoutFilterRequest;
use App\Services\Marketer\Payouts\PayoutReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class MarketerPayoutController extends Controller
{
    public function __construct(private readonly PayoutReport $report) {}

    public function index(MarketerPayoutFilterRequest $request)
    {
        return view('admin.marketers.payouts.index', $this->data($request));
    }

    public function export(MarketerPayoutFilterRequest $request)
    {
        $data = $this->data($request) + ['generatedBy' => $request->user()->full_name];

        $who = $data['marketer'] ? Str::slug($data['marketer']->user?->full_name ?: 'marketer') : 'all-marketers';
        $filename = "payouts-{$who}-" . ($data['period']?->key() ?? 'all-months') . '.pdf';

        // Real PDF download when barryvdh/laravel-dompdf is installed
        if (class_exists(Pdf::class)) {
            return Pdf::loadView('admin.marketers.payouts.pdf', $data + ['printMode' => false])
                ->setPaper('a4', 'landscape')
                ->download($filename);
        }

        // Without the package, open a print-ready page instead
        return response()->view('admin.marketers.payouts.pdf', $data + ['printMode' => true]);
    }

    // Shared by the page and the PDF so their figures always match
    private function data(MarketerPayoutFilterRequest $request): array
    {
        $marketer = $request->marketer();
        $period = $request->period();

        return compact('marketer', 'period') + $this->report->build($marketer, $period);
    }
}
