@extends('layout.marketer')

@section('title', 'Role - Agii')
@section('page-title', $role->exists ? $role->name : 'New role')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="card card-body mb-3">
        @csrf
        @if ($role->exists) @method('PUT') @endif

        <label class="form-label">Name</label>
        <input name="name" class="form-control mb-3" value="{{ old('name', $role->name) }}" required
            @readonly($role->name === \App\Services\Access\RoleService::OPERATIONS_MANAGER)>

        @foreach ($permissions as $permission)
            <label class="form-check">
                <input type="checkbox" class="form-check-input" name="permissions[]" value="{{ $permission->value }}"
                    @checked($role->exists && $role->permissions->contains('name', $permission->value))>
                {{ $permission->label() }}
            </label>
        @endforeach

        <button class="btn btn-primary mt-3">Save role</button>
    </form>

    @if ($role->exists)
        <div class="card card-body">
            <h6>Members</h6>
            <form method="POST" action="{{ route('admin.roles.members.store', $role) }}" class="d-flex gap-2 mb-3">
                @csrf
                <input type="email" name="email" class="form-control" placeholder="Staff email" required>
                <button class="btn btn-primary">Add</button>
            </form>

            @foreach ($members as $member)
                <form method="POST" action="{{ route('admin.roles.members.destroy', [$role, $member]) }}" class="d-flex justify-content-between mb-2">
                    @csrf @method('DELETE')
                    <span>{{ $member->name }} ({{ $member->email }})</span>
                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
            @endforeach
        </div>

        @if ($role->name !== \App\Services\Access\RoleService::OPERATIONS_MANAGER)
            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="mt-3">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Delete role</button>
            </form>
        @endif
    @endif
@endsection
