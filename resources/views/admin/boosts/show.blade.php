@extends('layout.marketer')

@section('title', 'Boost Details - Agii')
@section('page-title', 'Boost Details')

@section('content')
    @php($status = $boost->status())

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Boost subscription #{{ $boost->id }}</h5>
            <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
        </div>
        <a href="{{ route('admin.boosts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to boosts
        </a>
    </div>

    <div class="row mb-3">
        <x-admin.stat-card label="Amount" :value="'₦' . number_format($boost->amount, 2)" icon="fa-coins" color="success" />
        <x-admin.stat-card label="Started" :value="$boost->starts_at?->format('M d, Y') ?? 'N/A'" icon="fa-play" color="primary" />
        <x-admin.stat-card label="Expires" :value="$boost->expires_at?->format('M d, Y') ?? 'N/A'" icon="fa-hourglass-half" color="warning"
            :hint="$boost->expires_at?->diffForHumans()" />
        <x-admin.stat-card label="Slots Used" :value="$boost->boostedProducts->count() . ' of ' . config('boost.max_boosted_products')"
            icon="fa-box" color="info" />
    </div>

    <div class="row">
        <div class="col-lg-8">
            <x-admin.detail-list title="Subscription" :rows="[
                'Reference' => $boost->payment_reference ?? 'N/A',
                'Payment method' => ucfirst((string) $boost->payment_method) ?: 'N/A',
                'Bought on' => $boost->created_at?->format('M d, Y h:i A'),
                'Started' => $boost->starts_at?->format('M d, Y h:i A') ?? 'N/A',
                'Expires' => $boost->expires_at?->format('M d, Y h:i A') ?? 'N/A',
            ]" />

            <div class="card mb-3">
                <div class="card-header"><h6 class="card-title mb-0">Products boosted now</h6></div>
                <div class="card-body">
                    {{-- Boosts belong to the vendor, so a past subscription never lists products --}}
                    @if ($status->isLive() && $boost->boostedProducts->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach ($boost->boostedProducts as $product)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <a href="{{ $product->chatUrl() }}" target="_blank">{{ $product->title }}</a>
                                        @if ($product->is_boost_carousel_pick)
                                            <span class="badge bg-dark">Carousel pick</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">Ends {{ $product->boost_expires_at->format('M d, Y') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted">No products are boosted under this subscription.</span>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h6 class="card-title mb-0">Vendor's boost history</h6></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Bought</th>
                                    <th>Amount</th>
                                    <th>Expires</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($history as $past)
                                    <tr @class(['table-active' => $past->is($boost)])>
                                        <td>{{ $past->created_at->format('M d, Y') }}</td>
                                        <td>₦{{ number_format($past->amount, 2) }}</td>
                                        <td>{{ $past->expires_at?->format('M d, Y') ?? 'N/A' }}</td>
                                        <td><span class="badge {{ $past->status()->badgeClass() }}">{{ $past->status()->label() }}</span></td>
                                        <td>
                                            <a href="{{ route('admin.boosts.show', $past) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            @include('admin.partials.vendor-card', ['user' => $boost->user])
            <div class="text-end">
                <a href="{{ route('admin.payments.show', ['boost', $boost->id]) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-credit-card me-1"></i>View payment record
                </a>
            </div>
        </div>
    </div>
@endsection
