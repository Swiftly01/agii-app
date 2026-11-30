<?php

namespace App\Services\Payments\Sources;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\VendorSubscription;
use App\Services\Payments\PaymentDetail;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

// Vendor plan subscriptions, the description is the plan name
final class SubscriptionPaymentSource extends AbstractPaymentSource
{
    public function type(): PaymentType
    {
        return PaymentType::Subscription;
    }

    protected function statusMap(): array
    {
        return [
            'active' => PaymentStatus::Successful,
            'expired' => PaymentStatus::Successful,
            'pending' => PaymentStatus::Pending,
            'failed' => PaymentStatus::Failed,
            'cancelled' => PaymentStatus::Cancelled,
        ];
    }

    public function query(): Builder
    {
        return DB::table('vendor_subscriptions as payment')
            ->leftJoin('payment_plans as plan', 'plan.id', '=', 'payment.payment_plan_id')
            ->selectRaw("'" . $this->type()->value . "' as type")
            ->addSelect([
                'payment.id as record_id',
                'payment.user_id',
                'plan.name as description',
                'payment.payment_reference as reference',
                'payment.amount',
            ])
            ->selectRaw($this->statusExpression('payment.status') . ' as status')
            ->addSelect('payment.created_at');
    }

    public function find(int $id): ?PaymentDetail
    {
        $payment = VendorSubscription::with(['user', 'paymentPlan'])->find($id);

        if (! $payment) {
            return null;
        }

        return new PaymentDetail(
            record: $this->record($payment, $payment->status, $payment->paymentPlan?->name, $payment->payment_reference),
            user: $payment->user,
            sections: [
                'Payment' => [
                    'Reference' => $payment->payment_reference ?? 'N/A',
                    'Method' => ucfirst((string) $payment->payment_method) ?: 'N/A',
                    'Stored status' => ucfirst($payment->status),
                    'Created' => $this->moment($payment->created_at),
                ],
                'Plan' => [
                    'Plan' => $payment->paymentPlan?->name ?? 'N/A',
                    'Billing cycle' => ucfirst((string) $payment->billing_cycle),
                    'Months' => $payment->months,
                    'Starts' => $this->moment($payment->starts_at),
                    'Expires' => $this->moment($payment->expires_at),
                ],
                'Amount breakdown' => array_filter([
                    'Subtotal' => $payment->subtotal !== null ? $this->money($payment->subtotal) : null,
                    'VAT rate' => $payment->vat_rate !== null ? "{$payment->vat_rate}%" : null,
                    'VAT amount' => $payment->vat_amount !== null ? $this->money($payment->vat_amount) : null,
                    'Total' => $this->money($payment->amount),
                ], fn ($value) => $value !== null),
                'Gateway' => $this->gatewaySection($payment->payment_details),
            ],
        );
    }
}
