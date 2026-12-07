@extends('layout.marketer')

@section('title', 'Payments - Agii')
@section('page-title', 'Payments')

@section('content')
    @include('staff.partials.flash')

    {{-- Platform-wide payment totals --}}
    <div class="row mb-2">
        <x-admin.stat-card label="Total Revenue" :value="'₦' . number_format($summary['revenue'], 2)" icon="fa-wallet" color="success"
            :hint="number_format($summary['transactions']) . ' payment records'" />
        <x-admin.stat-card label="This Month" :value="'₦' . number_format($summary['this_month'], 2)" icon="fa-calendar-check" color="primary" />
        <x-admin.stat-card label="Pending" :value="'₦' . number_format($summary['pending_amount'], 2)" icon="fa-clock" color="warning"
            :hint="number_format($summary['pending_count']) . ' awaiting payment'" />
        <x-admin.stat-card label="Failed" :value="number_format($summary['failed_count'])" icon="fa-circle-xmark" color="danger" />
    </div>

    {{-- Successful revenue per payment type --}}
    <div class="row mb-4">
        @foreach ($types as $type)
            <x-admin.stat-card :label="$type->label() . ' Revenue'" :value="'₦' . number_format($summary['revenue_by_type'][$type->value], 2)"
                :icon="$type->icon()" color="secondary" />
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-xl-3 d-flex align-items-center gap-2">
                    <h6 class="card-title mb-0">All Payments</h6>
                    {{-- Exports keep whatever search and filters are applied --}}
                    <a href="{{ route('admin.payments.export.csv', request()->query()) }}" class="btn btn-sm btn-success">
                        <i class="fas fa-file-csv me-1"></i>CSV
                    </a>
                    <a href="{{ route('admin.payments.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </a>
                </div>
                <div class="col-xl-9">
                    <x-admin.filter-bar :action="route('admin.payments.index')" :statuses="$statuses"
                        placeholder="Search payer, reference or item">
                        <select name="type" class="form-select" style="max-width: 190px;" onchange="this.form.submit()">
                            <option value="">All types</option>
                            @foreach ($types as $option)
                                <option value="{{ $option->value }}" @selected(request('type') === $option->value)>{{ $option->label() }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="from" class="form-control" style="max-width: 160px;" value="{{ request('from') }}" title="From date">
                        <input type="date" name="to" class="form-control" style="max-width: 160px;" value="{{ request('to') }}" title="To date">
                    </x-admin.filter-bar>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if ($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Payer</th>
                                <th>Type</th>
                                <th>Item</th>
                                <th>Reference</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>
                                        {{ $payment->createdAt->format('M d, Y') }}
                                        <small class="d-block text-muted">{{ $payment->createdAt->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <h6 class="mb-1">{{ $payment->payer }}</h6>
                                        <small class="text-muted">{{ $payment->email }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $payment->type->badgeClass() }}">
                                            <i class="fas {{ $payment->type->icon() }} me-1"></i>{{ $payment->type->label() }}
                                        </span>
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($payment->description, 40) }}</td>
                                    <td><code>{{ $payment->reference ?? 'N/A' }}</code></td>
                                    <td>₦{{ number_format($payment->amount, 2) }}</td>
                                    <td><span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->label() }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.payments.show', [$payment->type->value, $payment->id]) }}" class="btn btn-sm btn-primary" title="View details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($payment->status !== \App\Enums\PaymentStatus::Successful)
                                            {{-- Asks Paystack again and activates the payment if it was actually paid --}}
                                            <form action="{{ route('admin.payments.reverify', [$payment->type->value, $payment->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning" title="Reverify with Paystack">
                                                    <i class="fas fa-rotate"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $payments->links() }}
                </div>
            @else
                <div class="text-center py-5 text-muted">No payments found.</div>
            @endif
        </div>
    </div>
@endsection
