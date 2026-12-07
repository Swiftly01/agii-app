@extends('layout.marketer')

@section('title', 'Payment Details - Agii')
@section('page-title', 'Payment Details')

@section('content')
    @include('staff.partials.flash')

    @php($record = $detail->record)

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">{{ $record->type->label() }} payment #{{ $record->id }}</h5>
            <span class="badge {{ $record->status->badgeClass() }}">{{ $record->status->label() }}</span>
        </div>
        <div class="d-flex gap-2">
            @if ($record->status !== \App\Enums\PaymentStatus::Successful)
                {{-- Asks Paystack again and activates the payment if it was actually paid --}}
                <form action="{{ route('admin.payments.reverify', [$record->type->value, $record->id]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-rotate me-1"></i>Reverify with Paystack
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to payments
            </a>
        </div>
    </div>

    <div class="row mb-3">
        <x-admin.stat-card label="Amount" :value="'₦' . number_format($record->amount, 2)" icon="fa-wallet" color="success" />
        <x-admin.stat-card label="Type" :value="$record->type->label()" :icon="$record->type->icon()" color="primary" />
        <x-admin.stat-card label="Item" :value="\Illuminate\Support\Str::limit($record->description, 28)" icon="fa-tag" color="info" />
        <x-admin.stat-card label="Date" :value="$record->createdAt->format('M d, Y')" icon="fa-calendar" color="secondary"
            :hint="$record->createdAt->format('h:i A')" />
    </div>

    <div class="row">
        <div class="col-lg-8">
            {{-- Each payment source decides which sections it shows --}}
            @foreach ($detail->sections as $title => $rows)
                @if (count($rows) > 0)
                    <x-admin.detail-list :title="$title" :rows="$rows" />
                @endif
            @endforeach
        </div>
        <div class="col-lg-4">
            @include('admin.partials.vendor-card', ['user' => $detail->user])
        </div>
    </div>
@endsection
