<?php

namespace App\Services\Payments\Reset\Steps;

use App\Contracts\PaymentResetStep;
use Illuminate\Database\Eloquent\Builder;

// Shared behaviour for steps that act on one set of rows, a step only says which rows
abstract class ModelResetStep implements PaymentResetStep
{
    // The rows this step is responsible for
    abstract protected function query(): Builder;

    public function count(): int
    {
        return $this->query()->count();
    }

    public function run(): int
    {
        return $this->apply($this->query());
    }

    // Deletes the rows by default, steps that only zero some columns override this
    protected function apply(Builder $query): int
    {
        return $query->delete();
    }
}
