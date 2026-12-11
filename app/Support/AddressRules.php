<?php

namespace App\Support;

// Single source of truth for the address validation used by every sign-up and profile form
final class AddressRules
{
    // Matches the length of the users.address column
    public const MAX_LENGTH = 255;

    // Account types that cannot be saved without an address
    private const REQUIRED_FOR = ['vendor', 'customer'];

    // Rules for forms where the address is always compulsory
    public static function required(): array
    {
        return ['required', 'string', 'max:' . self::MAX_LENGTH];
    }

    // Rules for shared forms such as the profile page, only vendors and customers must fill it in
    public static function forUserType(?string $userType): array
    {
        return in_array($userType, self::REQUIRED_FOR, true)
            ? self::required()
            : ['nullable', 'string', 'max:' . self::MAX_LENGTH];
    }
}
