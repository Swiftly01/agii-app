{{-- Payout account status on the marketer dashboard --}}
<div class="content-card mb-4">
    <div class="card-header-modern d-flex flex-row align-items-center justify-content-between">
        <h6 class="card-title mb-0">Payout Account</h6>
        <a href="{{ route('marketer.bank-account.edit') }}" class="btn btn-sm btn-outline-primary">
            {{ $account ? 'Change' : 'Add account' }}
        </a>
    </div>
    <div class="card-body-modern">
        @if ($account)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="fw-bold">{{ $account->account_name }}</div>
                    <div class="text-muted small">{{ $account->bank_name }} · {{ $account->maskedNumber() }}</div>
                </div>
                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Verified</span>
            </div>
        @else
            <div class="text-muted">Add your bank account so we know where to send your commission.</div>
        @endif
    </div>
</div>
