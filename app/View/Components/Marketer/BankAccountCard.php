<?php

namespace App\View\Components\Marketer;

use App\Models\Marketer;
use App\Models\MarketerBankAccount;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

// Dashboard card showing the saved bank account or asking for one
class BankAccountCard extends Component
{
    public ?MarketerBankAccount $account;

    public function __construct(Marketer $marketer)
    {
        $this->account = $marketer->bankAccount;
    }

    public function render(): View
    {
        return view('components.marketer.bank-account-card');
    }
}
