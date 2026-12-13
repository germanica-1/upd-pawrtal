<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Locations</h2>
    </x-slot>

    <div class="page">
        <div class="card overflow-x-auto">
            <a href="{{ route('locations.create') }}" class="btn mb-4">Add Location</a>

            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Description</th><th>Animals</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($locations as $location)
                        <tr>
                            <td>{{ $location->LOC_ID }}</td>
                            <td>{{ $location->LOC_Name }}</td>
                            <td class="wrap">{{ Str::limit($location->LOC_Description, 60) }}</td>
                            <td>{{ $location->pets_count }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('locations.show', $location->LOC_ID) }}" class="link">Show</a>
                                    <a href="{{ route('locations.edit', $location->LOC_ID) }}" class="link">Edit</a>
                                    <form action="{{ route('locations.destroy', $location->LOC_ID) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this location?');">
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
