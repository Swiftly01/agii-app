{{-- Plan price, discount, VAT and total for one subscription quote --}}
@inject('processingFee', 'App\Services\Payments\ProcessingFee')
@php($charge ??= $processingFee->breakdown($quote->subtotal))
<table class="table table-bordered">
    <tr>
        <td>Plan price ({{ $quote->months }} × ₦{{ number_format($plan->monthly_price, 2) }})</td>
        <td class="text-end">₦{{ number_format($quote->listPrice, 2) }}</td>
    </tr>
    @if ($quote->discountAmount > 0)
        <tr class="text-success">
            <td>Discount ({{ rtrim(rtrim(number_format($quote->discountPercent, 1), '0'), '.') }}%)</td>
            <td class="text-end">-₦{{ number_format($quote->discountAmount, 2) }}</td>
        </tr>
    @endif
    <tr>
        <td>VAT ({{ rtrim(rtrim(number_format($charge['vat_rate'], 2), '0'), '.') }}%)</td>
        <td class="text-end">₦{{ number_format($charge['vat'], 2) }}</td>
    </tr>
    @if ($charge['paystack_fee'] > 0)
        <tr>
            <td>Paystack fee</td>
            <td class="text-end">₦{{ number_format($charge['paystack_fee'], 2) }}</td>
        </tr>
    @endif
    <tr class="table-primary">
        <td><strong>Total to pay</strong></td>
        <td class="text-end"><strong>₦{{ number_format($charge['total'], 2) }}</strong></td>
    </tr>
</table>
