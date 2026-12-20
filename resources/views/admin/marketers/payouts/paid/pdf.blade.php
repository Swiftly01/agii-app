<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Paid payments</title>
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

    <h1>Paid payments report</h1>
    <div class="meta">{{ $filters->summary() }}</div>
    <div class="meta">Generated {{ now()->format('M d, Y H:i') }} by {{ $generatedBy }}</div>
    <h2>Total paid: ₦{{ number_format($totals['commission'], 2) }} ({{ number_format($totals['count']) }} payments)</h2>

    @forelse ($sections as $section)
        <h2>{{ $section['marketer']->user?->full_name }} ({{ $section['marketer']->user?->phone }}) &middot; ₦{{ number_format($section['commission'], 2) }}</h2>
        <table>
            <tr><th>Paid on</th><th>Month earned</th><th>Vendor</th><th class="num">Subscription</th><th class="num">Rate</th><th class="num">Commission</th><th>Reference</th></tr>
            @foreach ($section['lines'] as $line)
                <tr>
                    <td>{{ $line['paid_at']?->format('M d, Y H:i') }}</td>
                    <td>{{ $line['month'] }}</td>
                    <td>{{ $line['vendor'] }}</td>
                    <td class="num">₦{{ number_format($line['base'], 2) }}</td>
                    <td class="num">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</td>
                    <td class="num">₦{{ number_format($line['commission'], 2) }}</td>
                    <td>{{ $line['reference'] ?: '-' }}</td>
                </tr>
            @endforeach
        </table>
    @empty
        <p>No paid payments match these filters.</p>
    @endforelse

    @if ($printMode)
        <script>window.addEventListener('load', function () { window.print(); });</script>
    @endif
</body>
</html>
