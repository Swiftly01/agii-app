@extends('layout.marketer')

@section('title', 'Change Password - Agii')
@section('page-title', $isOwn ? 'Change Password' : 'Reset password for '.$user->name)

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $isOwn ? route('admin.password.update') : route('admin.accounts.password.update', $user) }}" class="card card-body">
        @csrf @method('PUT')

        @if ($isOwn)
            <label class="form-label">Current password</label>
            <input type="password" name="current_password" class="form-control mb-3" autocomplete="current-password" required>
        @endif

        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control mb-3" autocomplete="new-password" required>

        <label class="form-label">Confirm new password</label>
        <input type="password" name="password_confirmation" class="form-control mb-3" autocomplete="new-password" required>

        <button class="btn btn-primary">Save password</button>
    </form>
@endsection
