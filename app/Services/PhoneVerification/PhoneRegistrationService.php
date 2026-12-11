<?php

namespace App\Services\PhoneVerification;

use App\Enums\VendorStatus;
use App\Models\User;
use App\Services\Marketer\ReferrerResolver;
use App\Services\ReferralCodeGenerator;

final class PhoneRegistrationService
{
    public function __construct(
        private readonly ReferralCodeGenerator $referralCodes,
        private readonly ReferrerResolver $referrers,
    ) {}

    // Expects data already validated by PhoneRegisterRequest with phone in E.164 format
    public function register(array $data): User
    {
        $userType = $data['user_type'];

        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'user_type' => $userType,
            'address' => $data['address'],
            'vendor_status' => $userType === 'vendor' ? VendorStatus::Approved->value : null,
            'vendor_approved_at' => $userType === 'vendor' ? now() : null,
            'referral_code' => $this->referralCodes->generate($data['first_name']),
            'referred_by' => $this->referrers->resolve($data['referral_code'] ?? null),
            'terms_accepted' => true,
        ]);
    }
}
