<?php

namespace App\Http\Requests\Admin;

use App\Enums\SpotlightStatus;

class SpotlightListRequest extends AdminListRequest
{
    protected function statusEnum(): string
    {
        return SpotlightStatus::class;
    }

    public function status(): ?SpotlightStatus
    {
        return SpotlightStatus::tryFrom($this->statusValue());
    }
}
