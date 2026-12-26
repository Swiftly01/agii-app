<?php

namespace App\Services\Chat;

use App\Models\User;
use Illuminate\Support\Collection;

// Single place that answers "who can this user chat with"
final class ContactDirectory
{
    // User types the viewer may contact
    public function typesFor(User $viewer): array
    {
        return config("chat.contacts.{$viewer->user_type}", []);
    }

    // Everyone the viewer may start a chat with
    public function contactsFor(User $viewer): Collection
    {
        return User::query()
            ->whereKeyNot($viewer->getKey())
            ->whereIn('user_type', $this->typesFor($viewer))
            ->orderBy('first_name')
            ->get();
    }

    // Guards against starting chats by editing the URL
    public function canContact(User $viewer, User $other): bool
    {
        return ! $viewer->is($other) && in_array($other->user_type, $this->typesFor($viewer), true);
    }
}
