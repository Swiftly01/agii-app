<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\CommissionTransaction;
use Illuminate\Database\Eloquent\Builder;

// Every commission credited to a marketer from a test subscription
final class CommissionTransactionsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Commission transactions';
    }

    protected function query(): Builder
    {
        return CommissionTransaction::query();
    }
}
