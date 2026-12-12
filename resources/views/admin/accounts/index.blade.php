@extends('layout.marketer')

@section('title', 'Admin Management - Agii')
@section('page-title', 'Admin Management')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary mb-3">New account</a>

    <div class="card table-responsive">
        <table class="table mb-0 align-middle">
            <tr><th>Name</th><th>Email</th><th>Access</th><th>Roles</th><th></th></tr>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ \App\Enums\AccessLevel::of($user)->label() }}</td>
                    <td>{{ $user->isStaff() ? $user->roles->pluck('name')->join(', ') : '' }}</td>
                    <td class="text-end">
                        @unless ($user->is(auth()->user()))
                            <a href="{{ route('admin.accounts.edit', $user) }}" class="me-2">Change access</a>
                            <a href="{{ route('admin.accounts.password.edit', $user) }}">Reset password</a>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="mt-3">{{ $users->links() }}</div>
@endsection
