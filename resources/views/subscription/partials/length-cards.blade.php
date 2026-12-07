{{-- Subscription length cards, $checkoutUrl turns a quote into the checkout link for the page using this partial --}}
@php($bestDiscount = $options->max('discountPercent'))

<div class="row">
    @foreach ($options as $quote)
        @php($isBest = $bestDiscount > 0 && $quote->discountPercent === $bestDiscount)
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card plan-card h-100 {{ $isBest ? 'border-primary' : '' }}">
                @if ($isBest)
                    <div class="card-header bg-primary text-white text-center"><strong>Best Value</strong></div>
                @endif
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title">{{ $quote->label }}</h5>

                    <h2 class="text-primary mb-0">₦{{ number_format($quote->total, 2) }}</h2>
                    <p class="text-muted mb-2">₦{{ number_format($quote->perMonth(), 2) }} / month</p>

                    @if ($quote->discountPercent > 0)
                        <p class="mb-2">
                            <span class="badge bg-success">Save {{ rtrim(rtrim(number_format($quote->discountPercent, 1), '0'), '.') }}%</span>
                            <small class="text-muted d-block">
                                <del>₦{{ number_format($quote->listPrice, 2) }}</del> you save ₦{{ number_format($quote->discountAmount, 2) }}
                            </small>
                        </p>
                    @endif

                    <small class="text-muted mb-3">
                        {{ $quote->vatInclusive ? 'Includes' : 'Plus' }} {{ $quote->vatRate }}% VAT (₦{{ number_format($quote->vatAmount, 2) }})
                    </small>

                    <a href="{{ $checkoutUrl($quote) }}" class="btn btn-primary mt-auto">Continue to Checkout</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
    .plan-card { transition: transform 0.2s ease, box-shadow 0.2s ease; border: 2px solid transparent; }
    .plan-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); }
    .plan-card.border-primary { border-color: #0d6efd !important; }
</style>
