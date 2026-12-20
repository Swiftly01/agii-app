<?php

namespace App\Http\Controllers\Marketer;

use App\Exceptions\BankAccountException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketer\BankAccountRequest;
use App\Services\Marketer\BankAccount\BankAccountVerifier;
use App\Services\Marketer\BankAccount\BankDirectory;
use App\Services\Marketer\BankAccount\SaveBankAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class BankAccountController extends Controller
{
    public function edit(BankDirectory $directory)
    {
        $marketer = auth()->user()->marketer;

        try {
            $banks = $directory->all();
        } catch (BankAccountException $exception) {
            $banks = collect();
            session()->now('error', $exception->getMessage());
        }

        return view('marketer.bank-account.edit', [
            'bankAccount' => $marketer->bankAccount,
            'banks' => $banks,
        ]);
    }

    // Lets the form show the account name before saving
    public function resolve(BankAccountRequest $request, BankAccountVerifier $verifier): JsonResponse
    {
        try {
            $verified = $verifier->verify($request->validated('account_number'), $request->validated('bank_code'));
        } catch (BankAccountException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['account_name' => $verified->accountName]);
    }

    public function update(BankAccountRequest $request, SaveBankAccount $save): RedirectResponse
    {
        try {
            $save->handle(auth()->user()->marketer, $request->validated('account_number'), $request->validated('bank_code'));
        } catch (BankAccountException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('marketer.bank-account.edit')->with('success', 'Your bank account has been verified and saved.');
    }
}
