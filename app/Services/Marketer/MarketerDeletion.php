<?php

namespace App\Services\Marketer;

use App\Exceptions\MarketerDeletionException;
use App\Models\Marketer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Single owner of marketer deletion, so the safety checks cannot be skipped
final class MarketerDeletion
{
    public function __construct(private readonly MarketerCertificateStorage $certificates) {}

    public function handle(Marketer $marketer, User $admin): void
    {
        if ($marketer->user_id === $admin->id) {
            throw MarketerDeletionException::isYourself();
        }

        DB::transaction(function () use ($marketer) {
            // Locking the marketer stops a commission being added while we check
            $locked = Marketer::whereKey($marketer->id)->lockForUpdate()->firstOrFail();

            // Commission records are payout history, deleting the marketer would erase them
            $commissions = $locked->commissionTransactions()->count();

            if ($commissions > 0) {
                throw MarketerDeletionException::hasCommissions($commissions);
            }

            // Deleting the user removes the marketer profile and bank account, referred vendors are kept
            $locked->user ? $locked->user->delete() : $locked->delete();
        });

        // The private certificate file is removed once the records are gone
        $this->certificates->delete($marketer->certificate_path);
    }
}
