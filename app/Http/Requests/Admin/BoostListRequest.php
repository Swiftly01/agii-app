<?php

namespace App\Http\Requests\Admin;

use App\Enums\BoostStatus;

class BoostListRequest extends AdminListRequest
{
    protected function statusEnum(): string
    {
        return BoostStatus::class;
    }

    public function status(): ?BoostStatus
    {
        return BoostStatus::tryFrom($this->statusValue());
    }
}
