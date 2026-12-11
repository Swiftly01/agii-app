{{-- A card holding a repeatable list: $name, $title, $addLabel and $fields, with rows from old input or the application --}}
@php
    $rows = array_values(old($name, $application->{$name} ?? []));
@endphp

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">{{ $title }}</h5></div>
    <div class="card-body">
        <div id="list-{{ $name }}" data-next="{{ count($rows) }}">
            @foreach ($rows as $index => $row)
                @include('employment.partials.edit-list-row', ['name' => $name, 'index' => $index, 'row' => $row, 'fields' => $fields])
            @endforeach
        </div>

        {{-- Blank row copied by the add button, __INDEX__ is swapped for the next position --}}
        <template id="template-{{ $name }}">
            @include('employment.partials.edit-list-row', ['name' => $name, 'index' => '__INDEX__', 'row' => [], 'fields' => $fields])
        </template>

        <button type="button" class="btn btn-outline-primary" data-add-row="{{ $name }}">
            <i class="fas fa-plus me-1"></i>{{ $addLabel }}
        </button>
    </div>
</div>
