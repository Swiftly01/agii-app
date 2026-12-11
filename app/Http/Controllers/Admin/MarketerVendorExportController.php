<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarketerVendorExportRequest;
use App\Services\Marketer\MarketerDirectory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class MarketerVendorExportController extends Controller
{
    // PDF of the vendors marketers added, optionally for one marketer and one month
    public function __invoke(MarketerVendorExportRequest $request, MarketerDirectory $directory)
    {
        $marketer = $request->marketer();
        $month = $request->month();

        $view = [
            'vendors' => $directory->vendorsForExport($marketer, $month),
            'marketer' => $marketer,
            'month' => $month,
            'generatedAt' => now(),
            'generatedBy' => $request->user()->full_name,
        ];

        $filename = $this->filename($marketer?->user?->full_name, $request->input('month'));

        // Real PDF download when barryvdh/laravel-dompdf is installed
        if (class_exists(Pdf::class)) {
            return Pdf::loadView('admin.marketers.vendors-pdf', $view + ['printMode' => false])
                ->setPaper('a4', 'landscape')
                ->download($filename);
        }

        // Until the package is installed, open a print-ready page where "Save as PDF" gives the same file
        return response()->view('admin.marketers.vendors-pdf', $view + ['printMode' => true]);
    }

    // e.g. vendors-added-by-jane-doe-2026-01.pdf, or the export date when no month is chosen
    private function filename(?string $marketerName, ?string $month): string
    {
        $who = $marketerName ? Str::slug($marketerName) : 'marketers';

        return "vendors-added-by-{$who}-" . ($month ?: now()->format('Y-m-d')) . '.pdf';
    }
}
