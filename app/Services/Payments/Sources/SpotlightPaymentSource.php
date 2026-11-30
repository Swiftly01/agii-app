<?php

namespace App\Services\Payments\Sources;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\HeroSpotlightPayment;
use App\Services\Payments\PaymentDetail;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

// Hero spotlight months, the description is the listing the vendor chose
final class SpotlightPaymentSource extends AbstractPaymentSource
{
    public function type(): PaymentType
    {
        return PaymentType::Spotlight;
    }

    protected function statusMap(): array
    {
        return [
            'paid' => PaymentStatus::Successful,
            'pending' => PaymentStatus::Pending,
            'failed' => PaymentStatus::Failed,
        ];
    }

    public function query(): Builder
    {
        return DB::table('hero_spotlight_payments as payment')
            ->leftJoin('products as product', 'product.id', '=', 'payment.product_id')
            ->selectRaw("'" . $this->type()->value . "' as type")
            ->addSelect([
                'payment.id as record_id',
                'payment.user_id',
                'product.title as description',
                'payment.reference',
                'payment.amount',
            ])
            ->selectRaw($this->statusExpression('payment.status') . ' as status')
            ->addSelect('payment.created_at');
    }

    public function find(int $id): ?PaymentDetail
    {
        $payment = HeroSpotlightPayment::with(['user', 'product'])->find($id);

        if (! $payment) {
            return null;
        }

        return new PaymentDetail(
            record: $this->record($payment, $payment->status->value, $payment->product?->title, $payment->reference),
            user: $payment->user,
            sections: [
                'Payment' => [
                    'Reference' => $payment->reference,
                    'Stored status' => $payment->status->label(),
                    'Created' => $this->moment($payment->created_at),
                    'Paid at' => $this->moment($payment->paid_at),
                ],
                'Listing' => [
                    'Product' => $payment->product?->title ?? 'Listing removed',
                ],
                'Gateway' => $this->gatewaySection($payment->payment_details),
            ],
        );
    }
}
