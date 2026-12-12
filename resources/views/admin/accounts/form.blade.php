@extends('layout.marketer')

@section('title', 'Admin Account - Agii')
@section('page-title', $user->exists ? $user->name : 'New account')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $user->exists ? route('admin.accounts.update', $user) : route('admin.accounts.store') }}" class="card card-body">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        @unless ($user->exists)
            @foreach (['first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone'] as $field => $label)
                <label class="form-label">{{ $label }}</label>
                <input name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" class="form-control mb-3" value="{{ old($field) }}" required>
            @endforeach

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" autocomplete="new-password" required>

            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control mb-3" autocomplete="new-password" required>
        @endunless

        <label class="form-label">Access level</label>
        <select name="access_level" class="form-select mb-3">
            @foreach ($levels as $level)
                <option value="{{ $level->value }}" @selected(old('access_level', $currentLevel->value) === $level->value)>{{ $level->label() }}</option>
            @endforeach
        </select>

        <label class="form-label">Roles (used by Staff only)</label>
        @forelse ($roles as $role)
            <label class="form-check">
                <input type="checkbox" class="form-check-input" name="roles[]" value="{{ $role }}"
                    @checked(in_array($role, old('roles', $user->exists ? $user->getRoleNames()->all() : [])))>
                {{ $role }}
            </label>
        @empty
            <p class="text-muted">No roles yet. <a href="{{ route('admin.roles.create') }}">Create one</a>.</p>
        @endforelse

        <button class="btn btn-primary mt-3">Save</button>
    </form>
@endsection
