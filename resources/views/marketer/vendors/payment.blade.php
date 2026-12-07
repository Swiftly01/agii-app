<!-- resources/views/marketer/vendors/payment.blade.php -->
@extends('layout.layout')
@section('title', 'Payment Setup - Marketer Dashboard')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-credit-card"></i> Setup Vendor Payment</h4>
                    </div>
                    <div class="card-body">
                        <!-- Vendor Info -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Vendor Information</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Name:</strong> {{ $vendor->first_name }} {{ $vendor->last_name }}<br>
                                            <strong>Email:</strong> {{ $vendor->email }}<br>
                                            <strong>Phone:</strong> {{ $vendor->phone }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Business:</strong> {{ $vendor->business_name }}<br>
                                            <strong>Category:</strong> {{ $vendor->business_category }}<br>
                                            <strong>Location:</strong> {{ $vendor->city }}, {{ $vendor->state }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Subscription lengths -->
                        <h5 class="border-bottom pb-2 mb-1">Choose a subscription length</h5>
                        <p class="text-muted mb-4">
                            {{ $vendor->first_name }} must subscribe before products can be posted. The longer the plan, the more you save.
                        </p>

                        @include('subscription.partials.length-cards', [
                            'options' => $options,
                            'checkoutUrl' => fn ($quote) => route('marketer.vendors.checkout', [$vendor->id, $plan->id, 'months' => $quote->months]),
                        ])

                        <!-- Commission Info -->
                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Commission Information</h6>
                                    <p class="mb-0">
                                        You will earn <strong>{{ rtrim(rtrim(number_format($commissionRate, 2), '0'), '.') }}% commission</strong> on each vendor subscription, calculated after VAT is taken out.
                                        It is added to your pending earnings once the payment succeeds.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('marketer.vendors.show', $vendor->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Vendor
                            </a>
                            <a href="{{ route('marketer.dashboard') }}" class="btn btn-outline-primary">
                                <i class="bi bi-speedometer"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection