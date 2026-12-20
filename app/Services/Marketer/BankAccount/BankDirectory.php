<?php

namespace App\Services\Marketer\BankAccount;

use App\Services\Paystack\PaystackBankApi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

// The list of banks a marketer can choose from
final class BankDirectory
{
    private const CACHE_KEY = 'paystack.banks';

    public function __construct(private readonly PaystackBankApi $api) {}

    // Bank names and codes sorted by name, cached because the list rarely changes
    public function all(): Collection
    {
        return Cache::remember(self::CACHE_KEY, now()->addDay(), fn () => $this->load());
    }

    public function nameFor(string $code): ?string
    {
        return $this->all()->firstWhere('code', $code)['name'] ?? null;
    }

    private function load(): Collection
    {
        return collect($this->api->banks())
            ->filter(fn (array $bank) => ($bank['active'] ?? true) && ($bank['type'] ?? 'nuban') === 'nuban')
            ->map(fn (array $bank) => ['name' => $bank['name'], 'code' => $bank['code']])
            ->unique('code')
            ->sortBy('name')
            ->values();
    }
}
