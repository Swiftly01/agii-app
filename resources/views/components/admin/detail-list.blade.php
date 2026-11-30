@props(['title', 'rows'])

{{-- Card of label and value rows --}}
<div class="card mb-3">
    <div class="card-header"><h6 class="card-title mb-0">{{ $title }}</h6></div>
    <div class="card-body">
        <dl class="row mb-0">
            @foreach ($rows as $label => $value)
                <dt class="col-sm-4 text-muted fw-normal">{{ $label }}</dt>
                <dd class="col-sm-8">{{ $value }}</dd>
            @endforeach
        </dl>
    </div>
</div>
