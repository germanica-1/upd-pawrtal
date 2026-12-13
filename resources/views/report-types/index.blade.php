<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Report Types</h2>
    </x-slot>

    <div class="page">
        <div class="card overflow-x-auto">
            <a href="{{ route('report-types.create') }}" class="btn mb-4">Add Report Type</a>

            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Description</th><th>Reports</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        <tr>
                            <td>{{ $type->TYPE_ID }}</td>
                            <td>{{ $type->TYPE_Name }}</td>
                            <td class="wrap">{{ $type->TYPE_Description }}</td>
                            <td>{{ $type->reports_count }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('report-types.show', $type->TYPE_ID) }}" class="link">Show</a>
                                    <a href="{{ route('report-types.edit', $type->TYPE_ID) }}" class="link">Edit</a>
                                    <form action="{{ route('report-types.destroy', $type->TYPE_ID) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report type?');">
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
