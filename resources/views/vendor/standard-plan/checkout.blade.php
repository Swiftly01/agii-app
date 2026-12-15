@extends('layout.layout')
@section('title', 'Checkout')

{{-- Same figures the breakdown shows and Paystack is charged, so the Pay button never differs from the total --}}
@inject('processingFee', 'App\Services\Payments\ProcessingFee')
@php($charge = $processingFee->breakdown($quote->subtotal))
@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-7">
                @include('staff.partials.flash')

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-cart-check"></i> Checkout</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3"><strong>{{ $plan->name }}</strong> for <strong>{{ $quote->label }}</strong></p>

                        @include('subscription.partials.price-breakdown')

                        <form action="{{ route('vendor.standard-plan.pay') }}" method="POST">
                            @csrf
                            <input type="hidden" name="months" value="{{ $quote->months }}">

                            <p class="text-muted small">Pay securely with Paystack (card, bank transfer or USSD).</p>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('vendor.standard-plan.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Change Length
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-lock"></i> Pay ₦{{ number_format($charge['total'], 2) }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
