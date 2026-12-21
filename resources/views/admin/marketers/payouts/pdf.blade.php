<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Marketer payouts - {{ $period?->label() ?? 'All months' }}</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1f2937; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        h2 { font-size: 12px; margin: 16px 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #94c953; color: #fff; text-align: left; padding: 6px 5px; }
        td { padding: 5px; border-bottom: 1px solid #e5e7eb; }
        .num { text-align: right; }
        .meta { color: #6b7280; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    @if ($printMode)
        <button class="no-print" onclick="window.print()">Print / Save as PDF</button>
    @endif

    <h1>Marketer payouts &middot; {{ $period?->label() ?? 'All months' }}</h1>
    <div class="meta">Generated {{ now()->format('M d, Y H:i') }} by {{ $generatedBy }}</div>

    <h2>Summary by month</h2>
    <table>
        <tr><th>Month</th><th class="num">Commission</th><th class="num">Paid</th><th class="num">To pay</th></tr>
        @foreach ($months as $month)
            <tr><td>{{ $month['label'] }}</td><td class="num">₦{{ number_format($month['total'], 2) }}</td><td class="num">₦{{ number_format($month['paid'], 2) }}</td><td class="num">₦{{ number_format($month['to_pay'], 2) }}</td></tr>
        @endforeach
        <tr><td><strong>Total</strong></td><td class="num"><strong>₦{{ number_format($totals['total'], 2) }}</strong></td><td class="num"><strong>₦{{ number_format($totals['paid'], 2) }}</strong></td><td class="num"><strong>₦{{ number_format($totals['to_pay'], 2) }}</strong></td></tr>
    </table>

    @foreach ($sections as $section)
        <h2>{{ $section['marketer']->user?->full_name }} ({{ $section['marketer']->user?->phone }}) &middot; To pay ₦{{ number_format($section['to_pay'], 2) }}</h2>
        <div class="meta">Bank: {{ $section['marketer']->bankAccount?->summary() ?? 'No bank account added yet' }}</div>
        <table>
            <tr><th>Month</th><th>Vendor</th><th>Payments</th><th class="num">Commission</th><th class="num">Paid</th><th class="num">To pay</th><th>Reference</th></tr>
            @foreach ($section['lines'] as $line)
                <tr>
                    <td>{{ $line['month'] }}</td>
                    <td>{{ $line['vendor']?->business_name ?: $line['vendor']?->full_name }}</td>
                    <td>{{ $line['payments'] }}</td>
                    <td class="num">₦{{ number_format($line['total'], 2) }}</td>
                    <td class="num">₦{{ number_format($line['paid'], 2) }}</td>
                    <td class="num">₦{{ number_format($line['to_pay'], 2) }}</td>
                    <td>{{ $line['references'] ?: '-' }}</td>
                </tr>
            @endforeach
        </table>
    @endforeach

    @if ($printMode)
        <script>window.addEventListener('load', function () { window.print(); });</script>
    @endif
</body>
</html>
