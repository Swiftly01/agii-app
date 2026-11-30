@extends('layout.marketer')

@section('title', 'Hero Spotlight - Agii')
@section('page-title', 'Hero Spotlight')

@section('content')
    @include('staff.partials.flash')

    {{-- Platform-wide spotlight totals --}}
    <div class="row mb-4">
        <x-admin.stat-card label="Vendors Registered" :value="number_format($totals['vendors'])" icon="fa-store" color="primary" />
        <x-admin.stat-card label="Live Now" :value="number_format($totals['live'])" icon="fa-bolt" color="success" />
        <x-admin.stat-card label="Expiring Soon" :value="number_format($totals['expiring_soon'])" icon="fa-hourglass-half"
            color="warning" :hint="'Within ' . config('admin_revenue.expiring_soon_days') . ' days'" />
        <x-admin.stat-card label="Spotlight Revenue" :value="'₦' . number_format($totals['revenue'], 2)" icon="fa-coins" color="info" />
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h6 class="card-title mb-0">All Spotlight Vendors</h6>
                </div>
                <div class="col-md-8">
                    <x-admin.filter-bar :action="route('admin.spotlight.index')" :statuses="$statuses"
                        placeholder="Search vendor, store, phone or product" />
                </div>
            </div>
        </div>

        <div class="card-body">
            @if ($spotlights->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th>Product</th>
                                <th>On Homepage</th>
                                <th>Registered</th>
                                <th>Expires</th>
                                <th>Status</th>
                                <th>Months Paid</th>
                                <th>Total Paid</th>
                                <th>Last Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($spotlights as $spotlight)
                                @php($product = $spotlight->product)
                                <tr>
                                    <td>
                                        <h6 class="mb-1">{{ $spotlight->user?->full_name }}</h6>
                                        @if ($spotlight->user?->store)
                                            <small class="d-block text-muted">{{ $spotlight->user->store->store_name }}</small>
                                        @endif
                                        <small class="text-muted">{{ $spotlight->user?->email }}</small>
                                        @if ($spotlight->user?->phone)
                                            <small class="d-block text-muted">{{ $spotlight->user->phone }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product)
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $product->chatThumbnail() }}" alt="" width="40" height="40"
                                                    class="rounded me-2" style="object-fit: cover;">
                                                <div>
                                                    <a href="{{ $product->chatUrl() }}" target="_blank">{{ \Illuminate\Support\Str::limit($product->title, 40) }}</a>
                                                    <div>
                                                        <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ ucfirst($product->status) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Listing removed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $spotlight->isShowing() ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $spotlight->isShowing() ? 'Showing' : 'Not showing' }}
                                        </span>
                                    </td>
                                    <td>{{ $spotlight->created_at?->format('M d, Y') }}</td>
                                    <td>
                                        {{ $spotlight->expires_at->format('M d, Y') }}
                                        <small class="d-block text-muted">{{ $spotlight->expires_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $spotlight->status()->badgeClass() }}">{{ $spotlight->status()->label() }}</span>
                                    </td>
                                    <td class="text-center">{{ $spotlight->paid_months }}</td>
                                    <td>₦{{ number_format((float) $spotlight->total_paid, 2) }}</td>
                                    <td>{{ $spotlight->last_paid_at?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.spotlight.show', $spotlight) }}" class="btn btn-sm btn-primary" title="View details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $spotlights->links() }}
                </div>
            @else
                <div class="text-center py-5 text-muted">No spotlight vendors found.</div>
            @endif
        </div>
    </div>
@endsection
