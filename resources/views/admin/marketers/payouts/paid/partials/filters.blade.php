{{-- Every filter is optional --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.marketers.payouts.paid.index') }}" class="row g-2 align-items-end">
            @if ($filters->marketer)
                <input type="hidden" name="marketer" value="{{ $filters->marketer->id }}">
            @endif
            <div class="col-md-3">
                <label class="form-label small mb-1">Commission month</label>
                <input type="month" name="month" class="form-control" value="{{ $filters->period?->key() }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Paid from</label>
                <input type="date" name="paid_from" class="form-control" value="{{ $filters->paidFrom }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Paid to</label>
                <input type="date" name="paid_to" class="form-control" value="{{ $filters->paidTo }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.marketers.payouts.paid.index', $filters->marketer ? ['marketer' => $filters->marketer->id] : []) }}" class="btn btn-outline-secondary">Reset</a>
                <a href="{{ route('admin.marketers.payouts.paid.export', request()->only('marketer', 'month', 'paid_from', 'paid_to')) }}" class="btn btn-danger ms-auto">
                    <i class="fas fa-file-pdf me-1"></i>Export PDF
                </a>
            </div>
        </form>
        @if ($errors->any())
            <div class="text-danger small mt-2">{{ $errors->first() }}</div>
        @endif
    </div>
</div>
