<?php

namespace App\Http\Middleware;

use App\Services\Marketer\ProductPostingPolicy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Stops a vendor the subscription rule covers from posting until a subscription is active
class EnsureVendorCanPost
{
    public function __construct(private readonly ProductPostingPolicy $policy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->user_type !== 'vendor' || $this->policy->canPostFor($user)) {
            return $next($request);
        }

        $message = 'You need an active subscription before you can post. Choose a length below to continue.';

        if ($this->policy->isMarketerVendor($user)) {
            $message .= ' Your marketer can also activate one for you.';
        }

        return redirect()->route('vendor.standard-plan.index')->with('warning', $message);
    }
}
