<?php

namespace App\Services\Payments\Sources;

use App\Contracts\PaymentRecordSource;
use App\Enums\PaymentStatus;
use App\Services\Payments\PaymentRecord;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

abstract class AbstractPaymentSource implements PaymentRecordSource
{
    // The table's own status words mapped onto PaymentStatus, used by both the list query and the detail page
    abstract protected function statusMap(): array;

    // SQL that turns the stored status column into a PaymentStatus value, any unknown word reads as pending
    protected function statusExpression(string $column): string
    {
        $branches = collect($this->statusMap())
            ->map(fn (PaymentStatus $status, string $stored) => "WHEN '{$stored}' THEN '{$status->value}'")
            ->implode(' ');

        return "CASE {$column} {$branches} ELSE '" . PaymentStatus::Pending->value . "' END";
    }

    protected function resolveStatus(string $stored): PaymentStatus
    {
        return $this->statusMap()[$stored] ?? PaymentStatus::Pending;
    }

    // Builds the shared record from a payment model that has its user loaded
    protected function record(Model $payment, string $stored, ?string $description, ?string $reference): PaymentRecord
    {
        return new PaymentRecord(
            type: $this->type(),
            id: $payment->id,
            payer: (string) $payment->user?->full_name,
            email: $payment->user?->email,
            description: $description ?: $this->type()->label(),
            reference: $reference,
            amount: (float) $payment->amount,
            status: $this->resolveStatus($stored),
            createdAt: $payment->created_at->toImmutable(),
        );
    }

    // What Paystack told us about the charge, only the fields that were actually saved
    protected function gatewaySection(?array $details): array
    {
        return array_filter([
            'Gateway response' => data_get($details, 'gateway_response'),
            'Channel' => data_get($details, 'channel'),
            'Paid at (gateway)' => data_get($details, 'paid_at'),
            'Currency' => data_get($details, 'currency'),
        ], fn ($value) => is_scalar($value) && filled($value));
    }

    protected function money(float|string|null $amount): string
    {
        return '₦' . number_format((float) $amount, 2);
    }

    protected function moment(?CarbonInterface $date): string
    {
        return $date?->format('M d, Y h:i A') ?? 'N/A';
    }
}
