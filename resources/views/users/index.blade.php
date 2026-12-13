<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Users</h2>
    </x-slot>

    <div class="page">
        <div class="card overflow-x-auto">
            <a href="{{ route('users.create') }}" class="btn mb-4">Add User</a>

            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role?->role_name ?? '—' }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('users.show', $user->id) }}" class="link">Show</a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="link">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-gray-500">No records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
