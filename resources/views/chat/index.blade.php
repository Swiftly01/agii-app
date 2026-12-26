@extends($layout)

@section('title', 'Chat - Agii')
@section('page-title', 'Chat')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
@endpush

@section('content')
    <div class="row chat-container g-3">
        <div class="col-md-4">
            <div class="chat-sidebar h-100 d-flex flex-column">
                @include('chat.partials.conversations')
                @include('chat.partials.contacts')
            </div>
        </div>
        <div class="col-md-8">
            @include('chat.partials.window')
        </div>
    </div>

    @include('chat.partials.group-modal')
@endsection

@push('scripts')
    <script src="{{ asset('js/chat.js') }}"></script>
@endpush
