{{-- Vendor contact card shared by the spotlight, boost and payment detail pages --}}
<div class="card mb-3">
    <div class="card-header"><h6 class="card-title mb-0">Vendor</h6></div>
    <div class="card-body">
        @if ($user)
            <h6 class="mb-1">{{ $user->full_name }}</h6>
            @if ($user->store)
                <div class="text-muted">{{ $user->store->store_name }}</div>
            @endif
            <div><i class="fas fa-envelope me-2 text-muted"></i>{{ $user->email }}</div>
            @if ($user->phone)
                <div><i class="fas fa-phone me-2 text-muted"></i>{{ $user->phone }}</div>
            @endif
            <div class="text-muted small mt-2">Joined {{ $user->created_at?->format('M d, Y') }}</div>
            <a href="{{ route('admin.vendors.show', $user->id) }}" class="btn btn-sm btn-outline-primary mt-3">
                <i class="fas fa-user me-1"></i>View vendor profile
            </a>
        @else
            <span class="text-muted">This vendor account no longer exists.</span>
        @endif
    </div>
</div>
