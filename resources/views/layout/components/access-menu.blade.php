{{-- Menu for staff, each link shows only with its permission --}}
@foreach ([
    ['analytics.view', 'admin.analytics', 'fa-chart-line', 'Analytics'],
    ['vendors.view', 'admin.vendors.index', 'fa-store', 'Vendors'],
    ['marketers.view', 'admin.marketers.index', 'fa-bullhorn', 'Marketers'],
    ['customers.view', 'admin.customers.index', 'fa-users', 'Customers'],
] as [$permission, $route, $icon, $label])
    @can($permission)
        <a href="{{ route($route) }}" class="menu-item {{ request()->routeIs($route) ? 'active' : '' }}">
            <i class="fas {{ $icon }} menu-icon"></i>
            <span class="menu-text">{{ $label }}</span>
        </a>
    @endcan
@endforeach

<a href="{{ route('staff.dashboard') }}" class="menu-item">
    <i class="fas fa-id-badge menu-icon"></i>
    <span class="menu-text">Staff Portal</span>
</a>
