<?php

namespace App\Http\Requests\Admin;

use App\Models\Marketer;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

// Filters for the "vendors added by marketers" export: one marketer or all, one month or all time
class MarketerVendorExportRequest extends FormRequest
{
    // The permission middleware on the route already guards access
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'marketer' => ['nullable', 'integer', 'exists:marketers,id'],
            'month' => ['nullable', 'date_format:Y-m'],
        ];
    }

    // The chosen marketer, or null to export every marketer's vendors
    public function marketer(): ?Marketer
    {
        return $this->filled('marketer')
            ? Marketer::with('user')->findOrFail($this->integer('marketer'))
            : null;
    }

    // First day of the chosen month, or null to export every month
    public function month(): ?CarbonImmutable
    {
        return $this->filled('month')
            ? CarbonImmutable::createFromFormat('!Y-m', $this->string('month')->toString())
            : null;
    }
}
