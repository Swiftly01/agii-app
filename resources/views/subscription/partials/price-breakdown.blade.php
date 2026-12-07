{{-- Plan price, discount, VAT and total for one subscription quote --}}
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
    @unless ($quote->vatInclusive)
        <tr>
            <td>VAT ({{ $quote->vatRate }}%)</td>
            <td class="text-end">₦{{ number_format($quote->vatAmount, 2) }}</td>
        </tr>
    @endunless
    <tr class="table-primary">
        <td><strong>Total to pay</strong></td>
        <td class="text-end"><strong>₦{{ number_format($quote->total, 2) }}</strong></td>
    </tr>
    @if ($quote->vatInclusive)
        <tr class="text-muted">
            <td>Of which VAT ({{ $quote->vatRate }}%)</td>
            <td class="text-end">₦{{ number_format($quote->vatAmount, 2) }}</td>
        </tr>
    @endif
</table>
