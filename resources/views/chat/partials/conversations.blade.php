<div class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Messages</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newGroupModal">
        <i class="fas fa-plus me-1"></i> New Group
    </button>
</div>

{{-- Inbox tabs --}}
<div class="chat-tabs">
    @foreach (['all' => 'All', 'private' => 'Private', 'group' => 'Group'] as $key => $label)
        <button type="button" class="chat-tab {{ $loop->first ? 'active' : '' }}" data-inbox-filter="{{ $key }}">{{ $label }}</button>
    @endforeach
</div>

<div class="conversations-list flex-grow-1">
    @forelse ($conversations as $conversation)
        @php
            $isGroup = $conversation->type === 'group';
            $title = $isGroup ? $conversation->name : ($conversation->counterpartFor(auth()->user())?->first_name ?? 'Unknown');
        @endphp
        <a href="{{ route('chat.conversation', $conversation) }}" data-type="{{ $conversation->type }}"
           class="conversation-item text-decoration-none {{ $conversation->is($currentConversation) ? 'active' : '' }}">
            <div class="conversation-avatar {{ $isGroup ? 'group-avatar' : '' }}">{{ Str::substr($title, 0, 1) }}</div>
            <div class="conversation-info">
                <div class="conversation-name">{{ $title }}</div>
                <div class="conversation-last-message">{{ Str::limit($conversation->lastMessage?->body ?? 'No messages yet', 30) }}</div>
            </div>
            @if ($conversation->unread_count > 0 && ! $conversation->is($currentConversation))
                <span class="unread-badge">{{ $conversation->unread_count }}</span>
            @endif
        </a>
    @empty
        <p class="empty-state">No conversations yet</p>
    @endforelse
</div>
