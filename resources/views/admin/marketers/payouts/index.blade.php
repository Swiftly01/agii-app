@extends('layout.marketer')

@section('title', 'Marketer Payouts - Agii')
@section('page-title', 'Marketer Payouts')

@section('content')
    @include('staff.partials.flash')

    @include('admin.marketers.payouts.partials.filters')
    @include('admin.marketers.payouts.partials.summary')

    @forelse ($sections as $section)
        @include('admin.marketers.payouts.partials.marketer-section')
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">No commissions found.</div></div>
    @endforelse

    @can(\App\Enums\AdminPermission::ManageMarketers->value)
        @if ($period)
            @include('admin.marketers.payouts.partials.paid-modal')
        @endif
    @endcan
@endsection
