<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Http\Requests\Admin\PaymentListRequest;
use App\Services\Payments\PaymentLedger;
use App\Services\Payments\PaymentReverifier;

class AdminPaymentController extends Controller
{
    public function __construct(
        private readonly PaymentLedger $ledger,
        private readonly PaymentReverifier $reverifier,
    ) {}

    // Every payment in the app with search, status, type and date filters plus overview totals
    public function index(PaymentListRequest $request)
    {
        return view('admin.payments.index', [
            'payments' => $this->ledger->paginate($request->filters()),
            'summary' => $this->ledger->summary(),
            'statuses' => PaymentStatus::cases(),
            'types' => PaymentType::cases(),
        ]);
    }

    // Full record of one payment, whichever table it lives in
    public function show(PaymentType $type, int $id)
    {
        return view('admin.payments.show', ['detail' => $this->ledger->find($type, $id)]);
    }

    // Asks Paystack again about a pending or failed payment and activates it if it was actually paid
    public function reverify(PaymentType $type, int $id)
    {
        $result = $this->reverifier->reverify($type, $id);

        return back()->with($result->succeeded ? 'success' : 'error', $result->message);
    }
}
