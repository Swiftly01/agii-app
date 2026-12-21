@extends('layout.marketer')

@section('title', 'Paid Payments - Agii')
@section('page-title', 'Paid Payments')

@section('content')
    @include('staff.partials.flash')

    @include('admin.marketers.payouts.paid.partials.filters')

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between">
            <span class="text-muted">{{ $filters->summary() }}</span>
            <strong>{{ number_format($totals['count']) }} payments · ₦{{ number_format($totals['commission'], 2) }} paid</strong>
        </div>
    </div>

    @forelse ($sections as $section)
        @include('admin.marketers.payouts.paid.partials.marketer-section')
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">No paid payments match these filters.</div></div>
    @endforelse
@endsection
