{{-- One shared delete confirmation, filled in from the button that opened it --}}
<div class="modal fade" id="deleteMarketerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Delete marketer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Delete <strong data-field="name"></strong>?</p>
                <p class="text-muted small mb-0">
                    Their account, referral code and bank details are removed and they lose access immediately.
                    The <strong data-field="vendors"></strong> vendor(s) they referred are kept but no longer linked to them.
                    This cannot be undone. Marketers with commission history cannot be deleted.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, delete</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        // Copies the chosen marketer's details into the confirmation
        document.getElementById('deleteMarketerModal').addEventListener('show.bs.modal', function (event) {
            const data = event.relatedTarget.dataset;
            this.querySelector('form').action = data.action;
            this.querySelector('[data-field="name"]').textContent = data.name;
            this.querySelector('[data-field="vendors"]').textContent = data.vendors;
        });

        // Blocks a double click from submitting twice
        document.querySelector('#deleteMarketerModal form').addEventListener('submit', function () {
            this.querySelector('[type="submit"]').disabled = true;
        });
    </script>
@endpush
