
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Role List | Show Role') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">
                        Role Details
                    </h3>

                    <p class="mb-2">
                        <strong>Role ID:</strong>
                        {{ $role->id }}
                    </p>

                    <p class="mb-2">
                        <strong>Role Name:</strong>
                        {{ $role->role_name }}
                    </p>

                    <p class="mb-2">
                        <strong>Created At:</strong>
                        {{ $role->created_at }}
                    </p>

                    <p class="mb-4">
                        <strong>Updated At:</strong>
                        {{ $role->updated_at }}
                    </p>

                    <a href="{{ route('roles.index') }}"
                       class="text-blue-600 underline">
                        Back to Roles List
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
