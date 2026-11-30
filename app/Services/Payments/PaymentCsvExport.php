<?php

namespace App\Services\Payments;

use Symfony\Component\HttpFoundation\StreamedResponse;

// Streams payment records to the browser as a CSV file
final class PaymentCsvExport
{
    private const HEADINGS = ['Date', 'Payer', 'Email', 'Type', 'Item', 'Reference', 'Amount (NGN)', 'Status'];

    // Writes records one by one so the whole list never sits in memory
    public function download(iterable $records, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');

            // Byte order mark so Excel reads the file as UTF-8
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::HEADINGS);

            foreach ($records as $record) {
                fputcsv($out, $this->row($record));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function row(PaymentRecord $record): array
    {
        return array_map($this->safe(...), [
            $record->createdAt->format('Y-m-d H:i'),
            $record->payer,
            $record->email,
            $record->type->label(),
            $record->description,
            $record->reference,
            number_format($record->amount, 2, '.', ''),
            $record->status->label(),
        ]);
    }

    // Stops spreadsheet apps from running a cell that starts like a formula
    private function safe(?string $value): string
    {
        $value = (string) $value;

        return $value !== '' && str_contains('=+-@', $value[0]) ? "'" . $value : $value;
    }
}
