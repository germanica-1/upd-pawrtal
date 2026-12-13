
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('roles.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md mb-4">
                        Add Role
                    </a>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">ID</th>
                                <th class="px-6 py-3 text-left">Role Name</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td class="px-6 py-4">{{ $role->id }}</td>
                                    <td class="px-6 py-4">{{ $role->role_name }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('roles.show', $role->id) }}"
                                            class="text-blue-600 underline">
                                                Show
                                            </a>

                                            <a href="{{ route('roles.edit', $role->id) }}"
                                            class="text-blue-600 underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('roles.destroy', $role->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-red-600 underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
