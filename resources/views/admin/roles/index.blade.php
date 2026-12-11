@extends('layout.marketer')

@section('title', 'Role Management - Agii')
@section('page-title', 'Role Management')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary mb-3">New role</a>

    <div class="card table-responsive">
        <table class="table mb-0">
            <tr><th>Role</th><th>Members</th><th></th></tr>
            @forelse ($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->users_count }}</td>
                    <td class="text-end"><a href="{{ route('admin.roles.edit', $role) }}">Manage</a></td>
                </tr>
            @empty
                <tr><td colspan="3">No roles yet.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
