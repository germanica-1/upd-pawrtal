<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Users | Add User</h2>
    </x-slot>

    @php($user = null)

    <div class="page">
        <div class="card">
            <form action="{{ route('users.store') }}" method="POST" class="space-y-4 max-w-2xl">
                @csrf

                <div>
                    <label for="name" class="label">Full Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user?->name) }}" class="input" required>
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="label">Email *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user?->email) }}" class="input" required>
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="role_id" class="label">Role *</label>
                    <select name="role_id" id="role_id" class="input" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $user?->role_id) == $role->id)>{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="label">Password *</label>
                    <input type="password" name="password" id="password" class="input" autocomplete="new-password" required>
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn">Add User</button>
                    <a href="{{ route('users.index') }}" class="btn-secondary">Back to Users</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
