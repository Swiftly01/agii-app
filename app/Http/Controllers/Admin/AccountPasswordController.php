<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangeOwnPasswordRequest;
use App\Services\Access\PasswordService;

// Any admin or staff member changing their own password
class AccountPasswordController extends Controller
{
    public function __construct(private readonly PasswordService $passwords) {}

    public function edit()
    {
        return view('admin.accounts.password', ['user' => auth()->user(), 'isOwn' => true]);
    }

    public function update(ChangeOwnPasswordRequest $request)
    {
        $this->passwords->change($request->user(), $request->validated('password'), $request->session()->getId());

        return back()->with('success', 'Your password has been changed.');
    }
}
