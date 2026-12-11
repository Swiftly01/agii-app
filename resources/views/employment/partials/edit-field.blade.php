{{-- One labelled input, $field is [name, label, type, col, options?] and the value comes from old input or the application --}}
@php
    [$name, $label, $type, $col] = $field;
    $options = $field[4] ?? [];
    $value = old($name, $application->{$name});
    $value = $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value;
    $optionValues = array_is_list($options) ? array_combine($options, $options) : $options;

    // A saved value missing from the choices stays selectable so editing never drops it
    if ($type === 'select' && filled($value) && ! array_key_exists($value, $optionValues)) {
        $optionValues[$value] = $value;
    }
@endphp

<div class="col-md-{{ $col }}">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>

    @if ($type === 'select')
        <select class="form-select @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}">
            <option value="">Select...</option>
            @foreach ($optionValues as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" rows="2">{{ $value }}</textarea>
    @else
        <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}">
    @endif

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
