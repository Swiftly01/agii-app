{{-- What will be charged on Paystack for a base amount: base + VAT = total --}}
{{-- Expects $amount in naira, $label for the first line --}}
@inject('processingFee', 'App\Services\Payments\ProcessingFee')
@php
    $charge = $processingFee->breakdown((float) $amount);
    $rate = rtrim(rtrim(number_format($charge['vat_rate'], 2), '0'), '.');
@endphp

<table class="table table-sm mb-0 charge-breakdown">
    <tr>
        <td>{{ $label ?? 'Amount' }}</td>
        <td class="text-end">₦{{ number_format($charge['base'], 2) }}</td>
    </tr>
    <tr>
        <td>VAT ({{ $rate }}%)</td>
        <td class="text-end">₦{{ number_format($charge['vat'], 2) }}</td>
    </tr>
    @if ($charge['paystack_fee'] > 0)
        <tr>
            <td>Paystack fee</td>
            <td class="text-end">₦{{ number_format($charge['paystack_fee'], 2) }}</td>
        </tr>
    @endif
    <tr class="fw-bold">
        <td>Total to pay</td>
        <td class="text-end">₦{{ number_format($charge['total'], 2) }}</td>
    </tr>
</table>
