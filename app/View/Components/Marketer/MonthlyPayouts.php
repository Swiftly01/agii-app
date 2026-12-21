<?php

namespace App\View\Components\Marketer;

use App\Models\Marketer;
use App\Services\Marketer\Payouts\PayoutReport;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

// Month by month commission card for one marketer
class MonthlyPayouts extends Component
{
    // One row per month of commission, newest first
    public Collection $months;

    public function __construct(public Marketer $marketer, PayoutReport $report)
    {
        $this->months = $report->build($marketer)['months'];
    }

    public function render(): View
    {
        return view('components.marketer.monthly-payouts');
    }
}
