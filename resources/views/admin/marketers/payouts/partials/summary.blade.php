{{-- Totals for the current filter, then a month by month breakdown --}}
<div class="card mb-4">
    <div class="card-body table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Month</th><th class="text-end">Commission</th><th class="text-end">Paid</th><th class="text-end">To pay</th></tr>
            </thead>
            <tbody>
                @foreach ($months as $month)
                    <tr>
                        <td>{{ $month['label'] }}</td>
                        <td class="text-end">₦{{ number_format($month['total'], 2) }}</td>
                        <td class="text-end">₦{{ number_format($month['paid'], 2) }}</td>
                        <td class="text-end">₦{{ number_format($month['to_pay'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td>Total</td>
                    <td class="text-end">₦{{ number_format($totals['total'], 2) }}</td>
                    <td class="text-end">₦{{ number_format($totals['paid'], 2) }}</td>
                    <td class="text-end">₦{{ number_format($totals['to_pay'], 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
