@props(['action', 'statuses', 'placeholder' => 'Search'])

{{-- Search and status filter, extra filters go in the slot --}}
<form method="GET" action="{{ $action }}" class="d-flex flex-wrap justify-content-end gap-2">
    {{ $slot }}

    <select name="status" class="form-select" style="max-width: 170px;" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach ($statuses as $option)
            <option value="{{ $option->value }}" @selected(request('status') === $option->value)>{{ $option->label() }}</option>
        @endforeach
    </select>

    <input type="text" name="search" class="form-control" style="max-width: 280px;"
        placeholder="{{ $placeholder }}" value="{{ request('search') }}">

    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>

    @if (request()->hasAny(['search', 'status', 'type', 'from', 'to']))
        <a href="{{ $action }}" class="btn btn-outline-danger">Clear</a>
    @endif
</form>
