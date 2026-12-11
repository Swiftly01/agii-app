{{-- One row of a repeatable list, $name is the list, $index its position and $fields are [key, label, type, col] --}}
<div class="border rounded p-3 mb-3" data-row>
    <div class="row g-3">
        @foreach ($fields as [$key, $label, $type, $col])
            <div class="col-md-{{ $col }}">
                <label class="form-label">{{ $label }}</label>
                <input type="{{ $type }}" class="form-control @error("{$name}.{$index}.{$key}") is-invalid @enderror"
                       name="{{ $name }}[{{ $index }}][{{ $key }}]" value="{{ $row[$key] ?? '' }}">
                @error("{$name}.{$index}.{$key}")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-outline-danger mt-3" data-remove-row>
        <i class="fas fa-trash me-1"></i>Remove
    </button>
</div>
