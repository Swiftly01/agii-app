<div class="modal fade" id="newGroupModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" action="{{ route('chat.group.create') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Create New Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-3" placeholder="Group name" required>
                <div class="row">
                    @foreach ($contacts as $contact)
                        <label class="col-md-6 mb-2">
                            <input class="form-check-input me-2" type="checkbox" name="members[]" value="{{ $contact->id }}">
                            {{ $contact->first_name }} <small class="text-muted">({{ $contact->user_type }})</small>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Create Group</button>
            </div>
        </form>
    </div>
</div>
