<div class="border-top p-3">
    <h6 class="mb-2">Start New Chat</h6>

    {{-- Role filter and name search --}}
    <div class="btn-group btn-group-sm mb-2">
        <button type="button" class="btn btn-outline-secondary active" data-contact-filter="all">All</button>
        @foreach ($contactTypes as $type)
            <button type="button" class="btn btn-outline-secondary" data-contact-filter="{{ $type }}">{{ ucfirst($type) }}</button>
        @endforeach
    </div>
    <input type="search" id="contactSearch" class="form-control form-control-sm mb-2" placeholder="Search by name">

    <div class="contact-list d-flex flex-wrap gap-2">
        @forelse ($contacts as $contact)
            <a href="{{ route('chat.start', $contact) }}" class="btn btn-outline-primary btn-sm contact-item"
               data-role="{{ $contact->user_type }}" data-name="{{ Str::lower($contact->name) }}">
                <i class="fas fa-user me-1"></i>{{ $contact->first_name }}
                <small class="text-muted">({{ $contact->user_type }})</small>
            </a>
        @empty
            <small class="text-muted">No contacts available</small>
        @endforelse
    </div>
</div>
