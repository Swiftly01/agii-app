<?php

namespace App\Services\Employment;

use App\Models\EmploymentApplication;
use Illuminate\Support\Arr;

// Applies an admin's edits to a submitted application without touching its documents, signature, status or guarantors
final class EmploymentApplicationEditor
{
    // Repeatable lists and the keys each row keeps, the same shape the public form stores
    private const LISTS = [
        'educational_qualifications' => ['institution', 'qualification', 'date_obtained'],
        'professional_qualifications' => ['professional_body', 'membership_grade', 'year_obtained'],
        'employment_history' => ['organization', 'address', 'phone', 'position', 'from_date', 'to_date'],
    ];

    public function update(EmploymentApplication $application, array $data): EmploymentApplication
    {
        $application->update([
            ...Arr::except($data, array_keys(self::LISTS)),
            ...$this->lists($data),
        ]);

        return $application;
    }

    // Cleans every repeatable list, a list left out of the request is saved as empty
    private function lists(array $data): array
    {
        return collect(self::LISTS)
            ->map(fn (array $keys, string $list) => $this->rows($data[$list] ?? [], $keys))
            ->all();
    }

    // Keeps only known keys and drops rows the admin left blank
    private function rows(array $rows, array $keys): array
    {
        return collect($rows)
            ->map(fn (array $row) => Arr::only($row, $keys))
            ->filter(fn (array $row) => array_filter($row) !== [])
            ->values()
            ->all();
    }
}
