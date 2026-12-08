{{-- Homepage category menu, flyout lists the subcategories on hover or keyboard focus --}}
<div class="categories-sidebar bg-white rounded shadow-sm">
    <div class="categories-header bg-success text-white px-3 py-3 rounded-top">
        <h5 class="mb-0"><i class="bi bi-list me-2"></i> ALL CATEGORIES</h5>
    </div>

    <ul class="list-unstyled mb-0">
        @forelse ($menuCategories as $main)
            <li class="category-item border-bottom position-relative">
                <a href="{{ route('home.category', ['category' => $main->slug]) }}"
                   class="d-flex align-items-center justify-content-between px-3 py-2 text-dark text-decoration-none">
                    <span><i class="{{ $main->icon ?: 'bi bi-grid' }} me-2 text-success"></i>{{ $main->name }}</span>

                    @if ($main->menu_children->isNotEmpty())
                        <i class="bi bi-chevron-right small text-muted"></i>
                    @endif
                </a>

                @if ($main->menu_children->isNotEmpty())
                    <div class="subcategories-dropdown bg-white shadow rounded p-3 position-absolute start-100 top-0">
                        <div class="row g-1">
                            @foreach ($main->menu_children as $sub)
                                <div class="col-6">
                                    <a href="{{ route('home.category', ['category' => $sub->slug]) }}"
                                       class="text-dark text-decoration-none d-block p-2 rounded hover-bg">
                                        {{ $sub->name }}
                                        <small class="text-muted d-block">{{ $sub->menu_count }} {{ Str::plural('item', $sub->menu_count) }}</small>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </li>
        @empty
            <li class="text-center text-muted small px-3 py-4">Categories will appear here as vendors list products.</li>
        @endforelse

        <li class="text-center p-3">
            <a href="{{ route('products.index') }}" class="text-success fw-bold">
                <i class="bi bi-grid-3x3-gap me-1"></i> View All Products
            </a>
        </li>
    </ul>
</div>
