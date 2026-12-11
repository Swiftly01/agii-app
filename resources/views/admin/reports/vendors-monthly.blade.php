<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vendor Report {{ $month->format('F Y') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Vendor Report: {{ $month->format('F Y') }}</h2>
    <p>Active vendors this month: {{ $vendors->count() }} | Products posted: {{ $vendors->sum('products_count') }} | Subscriptions paid: ₦{{ number_format($vendors->sum('paid_total'), 2) }}</p>

    <table>
        <thead>
            <tr><th>Business</th><th>Vendor</th><th>Email</th><th>Phone</th><th>Joined</th><th>Products</th><th>Paid (₦)</th></tr>
        </thead>
        <tbody>
            @forelse ($vendors as $vendor)
                <tr>
                    <td>{{ $vendor->business_name ?? '-' }}</td>
                    <td>{{ $vendor->name }}</td>
                    <td>{{ $vendor->email ?? '-' }}</td>
                    <td>{{ $vendor->phone ?? '-' }}</td>
                    <td>{{ $vendor->created_at?->format('d M Y') }}</td>
                    <td>{{ $vendor->products_count }}</td>
                    <td>{{ number_format($vendor->paid_total ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No vendor activity in this month.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($printMode)
        <script>window.print();</script>
    @endif
</body>
</html>
