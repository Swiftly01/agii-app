{{-- Month picker and export button, leave the month empty to export every month --}}
<form method="GET" action="{{ route('admin.marketers.vendors.export-pdf') }}" class="d-flex align-items-center gap-2">
    @if ($marketer)
        <input type="hidden" name="marketer" value="{{ $marketer->id }}">
    @endif
    <input type="month" name="month" class="form-control form-control-sm" style="max-width: 170px;"
        max="{{ now()->format('Y-m') }}" pattern="\d{4}-\d{2}" placeholder="YYYY-MM"
        title="Month vendors were onboarded, leave empty for all months">
    <button type="submit" class="btn btn-sm btn-danger text-nowrap">
        <i class="fas fa-file-pdf me-1"></i>{{ $label ?? 'Export Vendors PDF' }}
    </button>
</form>
