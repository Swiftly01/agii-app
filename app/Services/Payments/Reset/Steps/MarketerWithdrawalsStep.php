<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\MarketerWithdrawal;
use Illuminate\Database\Eloquent\Builder;

// Withdrawal requests made against test earnings
final class MarketerWithdrawalsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Marketer withdrawals';
    }

    protected function query(): Builder
    {
        return MarketerWithdrawal::query();
    }
}
