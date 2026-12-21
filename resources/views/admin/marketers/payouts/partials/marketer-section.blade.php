<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0">{{ $section['marketer']->user?->full_name }}</h6>
            <small class="text-muted">{{ $section['marketer']->user?->phone }} · To pay: <strong>₦{{ number_format($section['to_pay'], 2) }}</strong></small>
            <div class="small">{{ $section['marketer']->bankAccount?->summary() ?? 'No bank account added yet' }}</div>
        </div>
        {{-- Paying is only possible for a single chosen month --}}
        @can(\App\Enums\AdminPermission::ManageMarketers->value)
            @if ($period && $section['to_pay'] > 0)
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#markPaidModal"
                    data-action="{{ route('admin.marketers.payouts.mark-paid', $section['marketer']) }}"
                    data-month="{{ $period->key() }}"
                    data-month-label="{{ $period->label() }}"
                    data-name="{{ $section['marketer']->user?->full_name }}"
                    data-amount="{{ number_format($section['to_pay'], 2, '.', '') }}"
                    data-label="₦{{ number_format($section['to_pay'], 2) }}">
                    Mark month as paid
                </button>
            @endif
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Month</th><th>Vendor</th><th>Payments</th><th class="text-end">Commission</th><th class="text-end">Paid</th><th class="text-end">To pay</th><th>Reference</th></tr>
            </thead>
            <tbody>
                @foreach ($section['lines'] as $line)
                    <tr>
                        <td>{{ $line['month'] }}</td>
                        <td>{{ $line['vendor']?->business_name ?: $line['vendor']?->full_name }}</td>
                        <td>{{ $line['payments'] }}</td>
                        <td class="text-end">₦{{ number_format($line['total'], 2) }}</td>
                        <td class="text-end">₦{{ number_format($line['paid'], 2) }}</td>
                        <td class="text-end">₦{{ number_format($line['to_pay'], 2) }}</td>
                        <td>{{ $line['references'] ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
