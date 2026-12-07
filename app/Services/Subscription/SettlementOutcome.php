<?php

namespace App\Services\Subscription;

// How an attempt to settle a subscription payment ended
enum SettlementOutcome: string
{
    case Activated = 'activated';
    case AlreadyActive = 'already_active';
    case StillPending = 'still_pending';
    case Failed = 'failed';
    case AmountMismatch = 'amount_mismatch';
    case NotFound = 'not_found';
    case Closed = 'closed';
    case VerificationUnavailable = 'verification_unavailable';

    // The subscription is running, whether it was just activated or already was
    public function isPaid(): bool
    {
        return in_array($this, [self::Activated, self::AlreadyActive], true);
    }

    // Message that is safe to show the buyer
    public function message(): string
    {
        return match ($this) {
            self::Activated => 'Payment successful! The subscription is now active.',
            self::AlreadyActive => 'The subscription is active.',
            self::StillPending => 'We have not received this payment yet. If you were charged, the subscription activates automatically within a few minutes.',
            self::Failed => 'The payment failed and you were not charged. Please try again.',
            self::AmountMismatch => 'The amount paid does not match the subscription. Please contact support.',
            self::NotFound => 'We could not find this payment. Please contact support.',
            self::Closed => 'This subscription can no longer be changed.',
            self::VerificationUnavailable => 'We could not confirm the payment right now. If you were charged, the subscription activates automatically shortly.',
        };
    }
}
