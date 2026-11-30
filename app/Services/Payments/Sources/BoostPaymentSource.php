<?php

namespace App\Services\Payments\Sources;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\BoostSubscription;
use App\Services\Payments\PaymentDetail;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

// Monthly boost subscriptions
final class BoostPaymentSource extends AbstractPaymentSource
{
    private const DESCRIPTION = 'Monthly boost';

    public function type(): PaymentType
    {
        return PaymentType::Boost;
    }

    protected function statusMap(): array
    {
        return [
            'active' => PaymentStatus::Successful,
            'expired' => PaymentStatus::Successful,
            'pending' => PaymentStatus::Pending,
            'failed' => PaymentStatus::Failed,
        ];
    }

    public function query(): Builder
    {
        return DB::table('boost_subscriptions as payment')
            ->selectRaw("'" . $this->type()->value . "' as type")
            ->addSelect([
                'payment.id as record_id',
                'payment.user_id',
            ])
            ->selectRaw("'" . self::DESCRIPTION . "' as description")
            ->addSelect([
                'payment.payment_reference as reference',
                'payment.amount',
            ])
            ->selectRaw($this->statusExpression('payment.status') . ' as status')
            ->addSelect('payment.created_at');
    }

    public function find(int $id): ?PaymentDetail
    {
        $payment = BoostSubscription::with('user')->find($id);

        if (! $payment) {
            return null;
        }

        return new PaymentDetail(
            record: $this->record($payment, $payment->status, self::DESCRIPTION, $payment->payment_reference),
            user: $payment->user,
            sections: [
                'Payment' => [
                    'Reference' => $payment->payment_reference ?? 'N/A',
                    'Method' => ucfirst((string) $payment->payment_method) ?: 'N/A',
                    'Stored status' => ucfirst($payment->status),
                    'Created' => $this->moment($payment->created_at),
                ],
                'Boost period' => [
                    'Starts' => $this->moment($payment->starts_at),
                    'Expires' => $this->moment($payment->expires_at),
                    'Boost status' => $payment->status()->label(),
                ],
                'Gateway' => $this->gatewaySection($payment->payment_details),
            ],
        );
    }
}
