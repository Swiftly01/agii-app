<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments report - Agii</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #6b7280; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #e9f5d8; }
        .right { text-align: right; }
        .total td { font-weight: bold; background: #f8fafc; }
    </style>
</head>
<body>
    <h1>Payments report</h1>
    <div class="meta">
        Generated {{ $generatedAt->format('M d, Y h:i A') }} by {{ $generatedBy }} &middot; {{ $payments->count() }} records
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Payer</th>
                <th>Type</th>
                <th>Item</th>
                <th>Reference</th>
                <th class="right">Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->createdAt->format('M d, Y') }}</td>
                    <td>{{ $payment->payer }}<br>{{ $payment->email }}</td>
                    <td>{{ $payment->type->label() }}</td>
                    <td>{{ $payment->description }}</td>
                    <td>{{ $payment->reference ?? 'N/A' }}</td>
                    <td class="right">NGN {{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->status->label() }}</td>
                </tr>
            @endforeach

            {{-- Only successful payments count towards the total --}}
            <tr class="total">
                <td colspan="5" class="right">Successful total</td>
                <td class="right">NGN {{ number_format($payments->where('status', \App\Enums\PaymentStatus::Successful)->sum('amount'), 2) }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    @if ($printMode)
        <script>window.print();</script>
    @endif
</body>
</html>
