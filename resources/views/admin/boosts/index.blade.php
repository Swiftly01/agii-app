@extends('layout.marketer')

@section('title', 'Boosts - Agii')
@section('page-title', 'Boosts')

@section('content')
    @include('staff.partials.flash')

    {{-- Platform-wide boost totals --}}
    <div class="row mb-4">
        <x-admin.stat-card label="Boost Revenue" :value="'₦' . number_format($totals['revenue'], 2)" icon="fa-coins" color="info" />
        <x-admin.stat-card label="Active Boosts" :value="number_format($totals['active'])" icon="fa-rocket" color="success" />
        <x-admin.stat-card label="Expiring Soon" :value="number_format($totals['expiring_soon'])" icon="fa-hourglass-half"
            color="warning" :hint="'Within ' . config('admin_revenue.expiring_soon_days') . ' days'" />
        <x-admin.stat-card label="Products Boosted" :value="number_format($totals['products'])" icon="fa-box" color="primary" />
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h6 class="card-title mb-0">All Boost Subscriptions</h6>
                </div>
                <div class="col-md-8">
                    <x-admin.filter-bar :action="route('admin.boosts.index')" :statuses="$statuses"
                        placeholder="Search vendor, store, product or reference" />
                </div>
            </div>
        </div>

        <div class="card-body">
            @if ($boosts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th>Boosted Products</th>
                                <th>Amount</th>
                                <th>Started</th>
                                <th>Expires</th>
                                <th>Status</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($boosts as $boost)
                                @php($status = $boost->status())
                                <tr>
                                    <td>
                                        <h6 class="mb-1">{{ $boost->user?->full_name }}</h6>
                                        @if ($boost->user?->store)
                                            <small class="d-block text-muted">{{ $boost->user->store->store_name }}</small>
                                        @endif
                                        <small class="text-muted">{{ $boost->user?->email }}</small>
                                    </td>
                                    <td>
                                        {{-- Products are the vendor's current boosts, so only a live subscription lists them --}}
                                        @if ($status->isLive() && $boost->boostedProducts->isNotEmpty())
                                            @foreach ($boost->boostedProducts as $product)
                                                <div>
                                                    <a href="{{ $product->chatUrl() }}" target="_blank">{{ \Illuminate\Support\Str::limit($product->title, 35) }}</a>
                                                    @if ($product->is_boost_carousel_pick)
                                                        <span class="badge bg-dark">Carousel pick</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                            <small class="text-muted">
                                                {{ $boost->boostedProducts->count() }} of {{ config('boost.max_boosted_products') }} slots used
                                            </small>
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                    <td>₦{{ number_format($boost->amount, 2) }}</td>
                                    <td>{{ $boost->starts_at?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        @if ($boost->expires_at)
                                            {{ $boost->expires_at->format('M d, Y') }}
                                            <small class="d-block text-muted">{{ $boost->expires_at->diffForHumans() }}</small>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></td>
                                    <td><code>{{ $boost->payment_reference ?? 'N/A' }}</code></td>
                                    <td>
                                        <a href="{{ route('admin.boosts.show', $boost) }}" class="btn btn-sm btn-primary" title="View details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $boosts->links() }}
                </div>
            @else
                <div class="text-center py-5 text-muted">No boost subscriptions found.</div>
            @endif
        </div>
    </div>
@endsection
