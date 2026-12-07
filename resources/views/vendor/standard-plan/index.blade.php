@extends('layout.layout')
@section('title', 'Subscription')

@section('content')
    <div class="container py-4">
        @include('staff.partials.flash')

        <h4 class="mb-1">Subscribe to start posting</h4>
        <p class="text-muted mb-4">
            {{ $plan->name }}: ₦{{ number_format($plan->monthly_price) }} a month. Pay for longer and save.
        </p>

        @if ($subscription)
            {{-- A new subscription is only sold once the current one has expired --}}
            <div class="alert alert-success">
                Your subscription is active until <strong>{{ $subscription->expires_at->format('M d, Y') }}</strong>
                ({{ $subscription->expires_at->diffForHumans() }}). You can renew once it has expired.
            </div>
        @else
            @include('subscription.partials.length-cards', [
                'options' => $options,
                'checkoutUrl' => fn ($quote) => route('vendor.standard-plan.checkout', ['months' => $quote->months]),
            ])
        @endif
    </div>
@endsection
