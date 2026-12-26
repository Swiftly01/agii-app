<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// Reads and creates internal (private and group) conversations
final class ChatInbox
{
    // Newest first, listing chats have their own inbox
    public function conversationsFor(User $viewer): Collection
    {
        return $viewer->conversations()
            ->where('conversations.type', '!=', Conversation::TYPE_LISTING)
            ->with(['participants', 'lastMessage'])
            ->withUnreadFor($viewer)
            ->latest('conversations.updated_at')
            ->get();
    }

    // Reuses the existing private thread between two people
    public function privateBetween(User $viewer, User $other): Conversation
    {
        return $viewer->conversations()
            ->where('conversations.type', Conversation::TYPE_PRIVATE)
            ->whereHas('participants', fn ($query) => $query->whereKey($other->getKey()))
            ->first()
            ?? $this->create(Conversation::TYPE_PRIVATE, [$viewer->getKey(), $other->getKey()]);
    }

    // Saves the conversation and its members together
    public function create(string $type, array $memberIds, ?string $name = null): Conversation
    {
        return DB::transaction(function () use ($type, $memberIds, $name) {
            $conversation = Conversation::create(['type' => $type, 'name' => $name]);
            $conversation->participants()->attach(array_unique($memberIds));

            return $conversation;
        });
    }
}
