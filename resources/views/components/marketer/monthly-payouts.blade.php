{{-- Month by month commission for one marketer, with a pay button per month --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="card-title mb-0">Monthly Payouts</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.marketers.payouts.paid.index', ['marketer' => $marketer->id]) }}" class="btn btn-sm btn-outline-primary">Paid payments</a>
            <a href="{{ route('admin.marketers.payouts.index', ['marketer' => $marketer->id]) }}" class="btn btn-sm btn-outline-secondary">Full payout report</a>
        </div>
    </div>
    <div class="card-body">
        <div class="small mb-3"><strong>Bank:</strong> {{ $marketer->bankAccount?->summary() ?? 'No bank account added yet' }}</div>
        @if ($months->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Month</th><th>Vendors</th><th class="text-end">Commission</th><th class="text-end">Paid</th><th class="text-end">To pay</th><th>Status</th><th>Reference</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($months as $month)
                            <tr>
                                <td>{{ $month['label'] }}</td>
                                <td>{{ $month['vendors'] }}</td>
                                <td class="text-end">₦{{ number_format($month['total'], 2) }}</td>
                                <td class="text-end">₦{{ number_format($month['paid'], 2) }}</td>
                                <td class="text-end">₦{{ number_format($month['to_pay'], 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $month['to_pay'] > 0 ? 'warning text-dark' : 'success' }}">{{ $month['to_pay'] > 0 ? 'Pending' : 'Paid' }}</span>
                                </td>
                                <td>{{ $month['references'] ?: '-' }}</td>
                                <td class="text-end">
                                    @can(\App\Enums\AdminPermission::ManageMarketers->value)
                                        @if ($month['to_pay'] > 0)
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#markPaidModal"
                                                data-action="{{ route('admin.marketers.payouts.mark-paid', $marketer) }}"
                                                data-month="{{ $month['key'] }}"
                                                data-month-label="{{ $month['label'] }}"
                                                data-name="{{ $marketer->user?->full_name }}"
                                                data-amount="{{ number_format($month['to_pay'], 2, '.', '') }}"
                                                data-label="₦{{ number_format($month['to_pay'], 2) }}">
                                                Mark as paid
                                            </button>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4 text-muted">No commissions earned yet.</div>
        @endif
    </div>
</div>
