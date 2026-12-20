<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// A marketer's Paystack verified bank account
class MarketerBankAccount extends Model
{
    protected $fillable = [
        'marketer_id',
        'bank_name',
        'bank_code',
        'account_number',
        'account_name',
        'verified_at',
    ];

    protected $casts = [
        'account_number' => 'encrypted',
        'verified_at' => 'datetime',
    ];

    public function marketer(): BelongsTo
    {
        return $this->belongsTo(Marketer::class);
    }

    // Account number with only the last four digits visible
    public function maskedNumber(): string
    {
        return str_repeat('•', 6) . substr($this->account_number, -4);
    }

    // Full details on one line for admins who make the transfer
    public function summary(): string
    {
        return "{$this->bank_name} · {$this->account_number} · {$this->account_name}";
    }
}
