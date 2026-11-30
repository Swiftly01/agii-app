@props(['label', 'value', 'icon', 'color' => 'primary', 'hint' => null])

{{-- Overview card, place inside a .row so the column sizing lines up --}}
<div class="col-xl-3 col-md-6 mb-3">
    <div class="card h-100">
        <div class="card-body d-flex align-items-center">
            <i class="fas {{ $icon }} fa-2x text-{{ $color }} me-3"></i>
            <div>
                <small class="text-muted">{{ $label }}</small>
                <h5 class="mb-0">{{ $value }}</h5>
                @if ($hint)
                    <small class="text-muted">{{ $hint }}</small>
                @endif
            </div>
        </div>
    </div>
</div>
