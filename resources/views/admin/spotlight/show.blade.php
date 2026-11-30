@extends('layout.marketer')

@section('title', 'Spotlight Details - Agii')
@section('page-title', 'Spotlight Details')

@section('content')
    @php($product = $spotlight->product)

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">{{ $spotlight->user?->full_name }}'s spotlight</h5>
            <span class="badge {{ $spotlight->status()->badgeClass() }}">{{ $spotlight->status()->label() }}</span>
            <span class="badge {{ $spotlight->isShowing() ? 'bg-success' : 'bg-secondary' }}">
                {{ $spotlight->isShowing() ? 'Showing on homepage' : 'Not showing on homepage' }}
            </span>
        </div>
        <a href="{{ route('admin.spotlight.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to spotlight
        </a>
    </div>

    <div class="row mb-3">
        <x-admin.stat-card label="Expires" :value="$spotlight->expires_at->format('M d, Y')" icon="fa-hourglass-half" color="warning"
            :hint="$spotlight->expires_at->diffForHumans()" />
        <x-admin.stat-card label="Months Paid" :value="number_format($spotlight->paid_months)" icon="fa-calendar-check" color="primary" />
        <x-admin.stat-card label="Total Paid" :value="'₦' . number_format((float) $spotlight->total_paid, 2)" icon="fa-coins" color="success" />
        <x-admin.stat-card label="Last Payment" :value="$spotlight->last_paid_at?->format('M d, Y') ?? 'N/A'" icon="fa-receipt" color="info" />
    </div>

    <div class="row">
        <div class="col-lg-8">
            <x-admin.detail-list title="Spotlight" :rows="[
                'Registered' => $spotlight->created_at?->format('M d, Y h:i A'),
                'Expires' => $spotlight->expires_at->format('M d, Y h:i A'),
                'Last updated' => $spotlight->updated_at?->format('M d, Y h:i A'),
            ]" />

            <div class="card mb-3">
                <div class="card-header"><h6 class="card-title mb-0">Showcased product</h6></div>
                <div class="card-body">
                    @if ($product)
                        <div class="d-flex align-items-center">
                            <img src="{{ $product->chatThumbnail() }}" alt="" width="64" height="64" class="rounded me-3" style="object-fit: cover;">
                            <div>
                                <a href="{{ $product->chatUrl() }}" target="_blank" class="fw-semibold">{{ $product->title }}</a>
                                <div class="text-muted small">
                                    <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($product->status) }}</span>
                                    @if ($product->price)
                                        &middot; ₦{{ number_format($product->price, 2) }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">The vendor's listing was removed, so nothing is showing.</span>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="card-title mb-0">Payment history</h6></div>
                <div class="card-body">
                    @if ($payments->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Product</th>
                                        <th>Reference</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr>
                                            <td>{{ $payment->created_at->format('M d, Y') }}</td>
                                            <td>{{ $payment->product?->title ?? 'Listing removed' }}</td>
                                            <td><code>{{ $payment->reference }}</code></td>
                                            <td>₦{{ number_format($payment->amount, 2) }}</td>
                                            <td><span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->label() }}</span></td>
                                            <td>
                                                <a href="{{ route('admin.payments.show', ['spotlight', $payment->id]) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <span class="text-muted">No payments yet.</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            @include('admin.partials.vendor-card', ['user' => $spotlight->user])
        </div>
    </div>
@endsection
