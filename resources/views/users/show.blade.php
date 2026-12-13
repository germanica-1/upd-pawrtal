<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Users | {{ $user->name }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <dl class="detail">
                <dt>User ID</dt><dd>{{ $user->id }}</dd>
                <dt>Name</dt><dd>{{ $user->name }}</dd>
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                <dt>Role</dt><dd>{{ $user->role?->role_name ?? '—' }}</dd>
                <dt>Contact Number</dt><dd>{{ $user->contact_number ?? '—' }}</dd>
                <dt>Date Created</dt><dd>{{ $user->created_at?->format('M d, Y') }}</dd>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('users.edit', $user->id) }}" class="btn">Edit</a>
            <a href="{{ route('users.index') }}" class="btn-secondary">Back to Users</a>
        </div>
    </div>
</x-app-layout>
