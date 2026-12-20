<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PayoutException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarkPayoutPaidRequest;
use App\Models\Marketer;
use App\Services\Marketer\Payouts\MarkMonthAsPaid;
use Illuminate\Http\RedirectResponse;

class MarkMarketerMonthPaidController extends Controller
{
    public function __invoke(MarkPayoutPaidRequest $request, Marketer $marketer, MarkMonthAsPaid $markAsPaid): RedirectResponse
    {
        $period = $request->period();

        try {
            $amount = $markAsPaid->handle($marketer, $period, (float) $request->validated('amount'), $request->validated('payment_reference'));
        } catch (PayoutException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', '₦' . number_format($amount, 2) . " marked as paid to {$marketer->user?->full_name} for {$period->label()}.");
    }
}
