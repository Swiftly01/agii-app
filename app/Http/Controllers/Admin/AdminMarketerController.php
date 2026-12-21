<?php

namespace App\Http\Controllers;

use App\Enums\MarketerStatus;
use App\Models\Marketer;
use App\Services\Marketer\MarketerApprovalService;
use App\Services\Marketer\MarketerCertificateStorage;
use App\Services\Marketer\MarketerDirectory;
use App\Services\Marketer\Payouts\PayoutReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMarketerController extends Controller
{
    public function __construct(
        private readonly MarketerDirectory $directory,
        private readonly MarketerApprovalService $approval,
        private readonly MarketerCertificateStorage $certificates,
        private readonly PayoutReport $payouts,
    ) {}

    // Marketer list with platform totals and per-marketer vendor and commission figures
    public function index(Request $request)
    {
        return view('admin.marketers.index', [
            'marketers' => $this->directory->paginate(
                $request->string('search')->toString() ?: null,
                MarketerStatus::tryFrom($request->string('status')->toString()),
            ),
            'totals' => $this->directory->totals(),
        ]);
    }

    // Approve an application, the marketer is emailed and gets full dashboard access
    public function approve(Marketer $marketer): RedirectResponse
    {
        $this->approval->approve($marketer, auth()->user());

        return back()->with('success', "{$marketer->user->full_name} has been approved as a marketer.");
    }

    // Reject an application with a reason that is emailed to the marketer
    public function reject(Request $request, Marketer $marketer): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        $this->approval->reject($marketer, auth()->user(), $validated['reason']);

        return back()->with('success', "{$marketer->user->full_name}'s application was rejected.");
    }

    // Lets an admin switch the subscription exemption on or off for one marketer's vendors
    public function updateSubscriptionExemption(Request $request, Marketer $marketer): RedirectResponse
    {
        $exempt = $request->boolean('exempt');

        $marketer->update(['subscription_exempt' => $exempt]);

        $name = $marketer->user->full_name;

        return back()->with('success', $exempt
            ? "{$name}'s vendors can now post without a subscription."
            : "{$name}'s vendors now need a subscription to post.");
    }

    // One marketer's referral code and every vendor they referred, with dates and commission
    public function show(Marketer $marketer)
    {
        $marketer->load(['user', 'reviewer'])->loadCount([
            'referredVendors',
            'referredVendors as vendors_with_products_count' => fn ($query) => $query->whereHas('products'),
        ]);

        return view('admin.marketers.show', [
            'marketer' => $marketer,
            'referrals' => $this->directory->referrals($marketer),
            // null when no document was uploaded, or when the stored file has gone missing
            'document' => $this->certificates->details($marketer->certificate_path),
            // one row per month of commission, newest first
            'payoutMonths' => $this->payouts->build($marketer)['months'],
        ]);
    }

    // Admin-only download of the CV / certificate a marketer attached at sign up
    public function certificate(Marketer $marketer)
    {
        abort_unless($this->certificates->exists($marketer->certificate_path), 404);

        return $this->certificates->download($marketer->certificate_path, $this->documentName($marketer));
    }

    // Admin-only preview of the same file in the browser, so a PDF or photo can be read without saving it
    public function viewCertificate(Marketer $marketer)
    {
        abort_unless($this->certificates->exists($marketer->certificate_path), 404);

        return $this->certificates->inline($marketer->certificate_path, $this->documentName($marketer));
    }

    private function documentName(Marketer $marketer): string
    {
        return 'certificate-' . Str::slug($marketer->user?->full_name ?: 'marketer');
    }
}