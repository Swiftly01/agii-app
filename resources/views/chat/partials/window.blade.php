<div class="chat-main">
    @if ($currentConversation)
        @php($other = $currentConversation->counterpartFor(auth()->user()))
        <div class="chat-header">
            <h6 class="mb-0">
                @if ($currentConversation->type === 'group')
                    {{ $currentConversation->name }} ({{ $currentConversation->participants->count() }} members)
                @else
                    {{ $other?->first_name ?? 'Unknown' }} <small>({{ $other?->user_type }})</small>
                @endif
            </h6>
        </div>

        {{-- The script reads its URLs and user id from these attributes --}}
        <div class="messages-container flex-grow-1" id="messages"
             data-user-id="{{ auth()->id() }}"
             data-poll-url="{{ route('chat.messages.new', $currentConversation) }}"
             data-delete-url="{{ url('chat/message') }}">
            @foreach ($currentConversation->messages as $message)
                <div class="message {{ $message->user_id === auth()->id() ? 'own-message' : 'other-message' }}" data-id="{{ $message->id }}">
                    <div class="message-sender">{{ $message->user->first_name }}</div>
                    <div>{{ $message->body }}</div>
                    <div class="message-time">{{ $message->created_at->format('M d, h:i A') }}</div>
                    @if ($message->user_id === auth()->id())
                        <div class="message-actions">
                            <button type="button" class="btn btn-sm btn-danger" data-delete title="Delete"><i class="fas fa-trash"></i></button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="chat-input-container">
            <form id="messageForm" action="{{ route('chat.message.send', $currentConversation) }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message..." maxlength="1000" required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send</button>
                </div>
            </form>
        </div>
    @else
        <div class="chat-welcome">
            <p class="text-muted">Select a conversation or start a new one</p>
        </div>
    @endif
</div>
