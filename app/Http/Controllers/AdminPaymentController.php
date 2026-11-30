<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Http\Requests\Admin\PaymentListRequest;
use App\Services\Payments\PaymentLedger;

class AdminPaymentController extends Controller
{
    public function __construct(private readonly PaymentLedger $ledger) {}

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
}
