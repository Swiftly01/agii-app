<?php

namespace App\Services\Paystack;

use App\Exceptions\BankAccountException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Thin wrapper around the Paystack bank endpoints
final class PaystackBankApi
{
    // Safety limit so a bad cursor can never loop forever
    private const MAX_PAGES = 10;

    // Every active Nigerian bank as raw Paystack rows
    public function banks(): array
    {
        $banks = [];
        $cursor = null;

        for ($page = 0; $page < self::MAX_PAGES; $page++) {
            $response = $this->request('/bank', array_filter(['country' => 'nigeria', 'perPage' => 100, 'next' => $cursor]));

            $banks = [...$banks, ...$response['data']];
            $cursor = $response['meta']['next'] ?? null;

            if (! $cursor) {
                break;
            }
        }

        return $banks;
    }

    // Asks Paystack who owns the account, returns the account name
    public function resolveAccountName(string $accountNumber, string $bankCode): string
    {
        $response = $this->request('/bank/resolve', ['account_number' => $accountNumber, 'bank_code' => $bankCode], notFoundOn422: true);

        return $response['data']['account_name'];
    }

    private function request(string $path, array $query, bool $notFoundOn422 = false): array
    {
        try {
            $response = $this->client()->get($path, $query);
        } catch (ConnectionException $exception) {
            Log::error('Paystack bank request failed: ' . $exception->getMessage());
            throw BankAccountException::unavailable();
        }

        // Paystack answers 422 when the account does not exist
        if ($notFoundOn422 && $response->status() === 422) {
            throw BankAccountException::notFound();
        }

        if ($response->failed() || ! $response->json('status')) {
            Log::error('Paystack bank request rejected', ['path' => $path, 'status' => $response->status(), 'message' => $response->json('message')]);
            throw BankAccountException::unavailable();
        }

        return $response->json();
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl(config('paystack.base_url'))
            ->withToken(config('paystack.secret_key'))
            ->acceptJson()
            ->timeout(15);
    }
}
