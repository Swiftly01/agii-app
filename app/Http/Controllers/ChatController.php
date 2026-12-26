<?php

namespace App\Http\Controllers;

use App\Http\Requests\Chat\CreateGroupRequest;
use App\Http\Requests\Chat\SendMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\Chat\ChatInbox;
use App\Services\Chat\ContactDirectory;
use App\Services\Chat\ConversationMessenger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(
        private ContactDirectory $directory,
        private ChatInbox $inbox,
        private ConversationMessenger $messenger,
    ) {}

    // Inbox with no thread open
    public function index(Request $request): View
    {
        return $this->page($request->user());
    }

    // Inbox with one thread open
    public function conversation(Request $request, Conversation $conversation): View
    {
        Gate::authorize('view', $conversation);
        $this->messenger->markRead($conversation, $request->user());

        return $this->page($request->user(), $conversation->load(['participants', 'messages.user']));
    }

    public function startConversation(Request $request, User $user)
    {
        abort_unless($this->directory->canContact($request->user(), $user), 403);

        return redirect()->route('chat.conversation', $this->inbox->privateBetween($request->user(), $user));
    }

    public function createGroup(CreateGroupRequest $request)
    {
        $members = [$request->user()->id, ...$request->validated('members')];
        $group = $this->inbox->create(Conversation::TYPE_GROUP, $members, $request->validated('name'));

        return redirect()->route('chat.conversation', $group)->with('success', 'Group created!');
    }

    public function sendMessage(SendMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $message = $this->messenger->send($conversation, $request->user(), $request->validated('message'));

        return response()->json(['message' => $this->present($message)]);
    }

    // Polled by the page every few seconds
    public function newMessages(Request $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);
        $this->messenger->markRead($conversation, $request->user());

        $messages = $this->messenger->since($conversation, $request->integer('last_message_id'));

        return response()->json($messages->map(fn (Message $message) => $this->present($message)));
    }

    public function deleteMessage(Request $request, Message $message): JsonResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403, 'You can only delete your own messages');
        $message->delete();

        return response()->json(['success' => true]);
    }

    // Data shared by both inbox screens
    private function page(User $viewer, ?Conversation $current = null): View
    {
        $types = $this->directory->typesFor($viewer);
        abort_if($types === [], 403);

        return view('chat.index', [
            'layout' => config("chat.layouts.{$viewer->user_type}", config('chat.default_layout')),
            'conversations' => $this->inbox->conversationsFor($viewer),
            'contacts' => $this->directory->contactsFor($viewer),
            'contactTypes' => $types,
            'currentConversation' => $current,
        ]);
    }

    // Only send the browser the fields it shows
    private function present(Message $message): array
    {
        return [
            'id' => $message->id,
            'user_id' => $message->user_id,
            'sender' => $message->user->first_name,
            'body' => $message->body,
            'time' => $message->created_at->format('M d, h:i A'),
        ];
    }
}
