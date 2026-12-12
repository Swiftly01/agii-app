<?php

namespace App\Services\Staff;

use App\Models\StaffProfile;
use App\Models\User;

class StaffProfileProvisioner
{
    // Safe to call repeatedly, the staff dashboard and attendance clock need this profile
    public function ensureFor(User $user): void
    {
        $profile = StaffProfile::withTrashed()->where('user_id', $user->id)->first();

        if ($profile) {
            // Restoring keeps the attendance history
            if ($profile->trashed()) {
                $profile->restore();
            }

            $profile->update(['status' => 'active']);

            return;
        }

        StaffProfile::create([
            'user_id' => $user->id,
            'staff_id' => 'STAFF'.date('Ym').str_pad(StaffProfile::withTrashed()->count() + 1, 4, '0', STR_PAD_LEFT),
            'department' => 'Unassigned',
            'designation' => 'Staff',
            'date_of_employment' => now(),
            'employment_type' => 'probation',
            'status' => 'active',
        ]);
    }
}
