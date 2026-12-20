<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0">{{ $section['marketer']->user?->full_name }}</h6>
            <small class="text-muted">{{ $section['marketer']->user?->phone }}</small>
        </div>
        <strong>{{ $section['count'] }} payments · ₦{{ number_format($section['commission'], 2) }}</strong>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Paid on</th><th>Month earned</th><th>Vendor</th><th class="text-end">Subscription</th><th class="text-end">Rate</th><th class="text-end">Commission</th><th>Reference</th></tr>
            </thead>
            <tbody>
                @foreach ($section['lines'] as $line)
                    <tr>
                        <td>{{ $line['paid_at']?->format('M d, Y H:i') }}</td>
                        <td>{{ $line['month'] }}</td>
                        <td>{{ $line['vendor'] }}</td>
                        <td class="text-end">₦{{ number_format($line['base'], 2) }}</td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</td>
                        <td class="text-end">₦{{ number_format($line['commission'], 2) }}</td>
                        <td>{{ $line['reference'] ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
