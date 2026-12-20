{{-- Leave the month empty to see every month --}}
<div class="card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between gap-2">
        <form method="GET" action="{{ route('admin.marketers.payouts.index') }}" class="d-flex gap-2">
            @if ($marketer)
                <input type="hidden" name="marketer" value="{{ $marketer->id }}">
            @endif
            <input type="month" name="month" class="form-control" value="{{ $period?->key() }}" max="{{ now()->format('Y-m') }}">
            <button type="submit" class="btn btn-primary">Show</button>
            <a href="{{ route('admin.marketers.payouts.index') }}" class="btn btn-outline-secondary">Reset</a>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.marketers.payouts.paid.index', request()->only('marketer')) }}" class="btn btn-outline-primary">Paid payments</a>
            <a href="{{ route('admin.marketers.payouts.export', request()->only('marketer', 'month')) }}" class="btn btn-danger">
                <i class="fas fa-file-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>
</div>
