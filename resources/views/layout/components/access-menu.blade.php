{{-- Menu for staff, each link shows only with its permission --}}
@foreach ([
    ['analytics.view', 'admin.analytics', 'fa-chart-line', 'Analytics'],
    ['vendors.view', 'admin.vendors.index', 'fa-store', 'Vendors'],
    ['marketers.view', 'admin.marketers.index', 'fa-bullhorn', 'Marketers'],
    ['customers.view', 'admin.customers.index', 'fa-users', 'Customers'],
    ['products.view', 'admin.products.pendinglist', 'fa-hourglass-half', 'Pending Advert'],
    ['products.view', 'admin.products.index', 'fa-box', 'All Advert'],
    ['categories.view', 'admin.categories.index', 'fa-sitemap', 'Categories'],
] as [$permission, $route, $icon, $label])
    @can($permission)
        <a href="{{ route($route) }}" class="menu-item {{ request()->routeIs($route) ? 'active' : '' }}">
            <i class="fas {{ $icon }} menu-icon"></i>
            <span class="menu-text">{{ $label }}</span>
        </a>
    @endcan
@endforeach
