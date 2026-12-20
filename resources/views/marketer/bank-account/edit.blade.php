@extends('layout.marketer')

@section('title', 'Payout Account - Agii Marketer')
@section('page-title', 'Payout Account')

@section('content')
    @include('staff.partials.flash')

    <div class="content-card">
        <div class="card-header-modern">
            <h6 class="card-title mb-0">Bank account</h6>
        </div>
        <div class="card-body-modern">
            @if ($bankAccount)
                <div class="alert alert-success">
                    <strong>{{ $bankAccount->account_name }}</strong><br>
                    {{ $bankAccount->bank_name }} · {{ $bankAccount->maskedNumber() }}
                    <span class="badge bg-success ms-2">Verified</span>
                </div>
                <p class="text-muted small">Saving a new account replaces this one. Future payouts go to the new account.</p>
            @endif

            <form method="POST" action="{{ route('marketer.bank-account.update') }}" id="bankAccountForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="bankCode" class="form-label">Bank</label>
                    <select name="bank_code" id="bankCode" class="form-select" required>
                        <option value="">Choose your bank</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank['code'] }}" @selected(old('bank_code', $bankAccount?->bank_code) === $bank['code'])>{{ $bank['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="accountNumber" class="form-label">Account number</label>
                    <input type="text" name="account_number" id="accountNumber" class="form-control" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" placeholder="10 digit account number" value="{{ old('account_number') }}" required>
                </div>

                <div id="verifyResult" class="mb-3" style="display: none;"></div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" id="verifyButton">Verify account</button>
                    <button type="submit" class="btn btn-primary" id="saveButton" disabled>Save account</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('bankAccountForm');
        const verifyButton = document.getElementById('verifyButton');
        const saveButton = document.getElementById('saveButton');
        const result = document.getElementById('verifyResult');

        // Shows a message under the form in a success or error colour
        function showResult(text, type) {
            result.className = 'alert alert-' + type;
            result.textContent = text;
            result.style.display = 'block';
        }

        // Any change to the details means they must be verified again
        form.querySelectorAll('select, input[name="account_number"]').forEach(function (field) {
            field.addEventListener('input', function () {
                saveButton.disabled = true;
                result.style.display = 'none';
            });
        });

        // Asks the server to confirm the account with Paystack
        verifyButton.addEventListener('click', async function () {
            if (!form.reportValidity()) return;

            verifyButton.disabled = true;
            verifyButton.textContent = 'Verifying...';

            try {
                const response = await fetch('{{ route('marketer.bank-account.resolve') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        bank_code: form.elements.bank_code.value,
                        account_number: form.elements.account_number.value,
                    }),
                });
                const data = await response.json();

                if (response.ok) {
                    showResult('Account name: ' + data.account_name, 'success');
                    saveButton.disabled = false;
                } else {
                    showResult(data.message || 'We could not verify this account.', 'danger');
                }
            } catch (error) {
                showResult('Something went wrong. Please try again.', 'danger');
            }

            verifyButton.disabled = false;
            verifyButton.textContent = 'Verify account';
        });
    </script>
@endpush
