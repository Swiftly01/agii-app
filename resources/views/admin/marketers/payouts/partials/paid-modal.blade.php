{{-- One shared confirmation, filled in from the button that opened it --}}
<div class="modal fade" id="markPaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="" class="modal-content">
            @csrf
            <input type="hidden" name="month">
            <input type="hidden" name="amount">
            <div class="modal-header">
                <h5 class="modal-title">Mark <span data-field="month"></span> as paid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Confirm you have paid <strong data-field="label"></strong> to <strong data-field="name"></strong>. This cannot easily be undone.</p>
                <label for="paymentReference" class="form-label">Payment reference (optional)</label>
                <input type="text" name="payment_reference" id="paymentReference" class="form-control" maxlength="255" placeholder="Bank transfer reference">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Yes, mark as paid</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        // Copies the chosen marketer's details into the confirmation
        document.getElementById('markPaidModal').addEventListener('show.bs.modal', function (event) {
            const data = event.relatedTarget.dataset;
            const form = this.querySelector('form');
            form.reset();
            form.action = data.action;
            form.elements.amount.value = data.amount;
            form.elements.month.value = data.month;
            this.querySelector('[data-field="month"]').textContent = data.monthLabel;
            this.querySelector('[data-field="label"]').textContent = data.label;
            this.querySelector('[data-field="name"]').textContent = data.name;
        });

        // Blocks a double click from submitting twice
        document.querySelector('#markPaidModal form').addEventListener('submit', function () {
            this.querySelector('[type="submit"]').disabled = true;
        });
    </script>
@endpush
