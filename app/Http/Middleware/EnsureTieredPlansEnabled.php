<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Closes the older tiered plan pages and checkout while only the standard subscription is on sale
class EnsureTieredPlansEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('subscription.tiered_plans_enabled')) {
            return $next($request);
        }

        // Keep a payment error sent here by the callback instead of replacing it
        $request->session()->reflash();

        $redirect = redirect()->route('vendor.standard-plan.index');

        return $request->session()->has('error')
            ? $redirect
            : $redirect->with('warning', 'Choose a subscription length to continue.');
    }
}
