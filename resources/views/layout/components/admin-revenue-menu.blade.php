{{-- Admin menu links for paid placements and payment records --}}
<a href="{{ route('admin.spotlight.index') }}"
    class="menu-item {{ request()->routeIs('admin.spotlight.*') ? 'active' : '' }}">
    <i class="fas fa-star menu-icon"></i>
    <span class="menu-text">Spotlight</span>
</a>

<a href="{{ route('admin.boosts.index') }}"
    class="menu-item {{ request()->routeIs('admin.boosts.*') ? 'active' : '' }}">
    <i class="fas fa-rocket menu-icon"></i>
    <span class="menu-text">Boosts</span>
</a>

<a href="{{ route('admin.payments.index') }}"
    class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
    <i class="fas fa-credit-card menu-icon"></i>
    <span class="menu-text">Payments</span>
</a>
