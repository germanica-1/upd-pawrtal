<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Vet Clinics</h2>
    </x-slot>

    <div class="page">
        <div class="card overflow-x-auto">
            <a href="{{ route('vet-clinics.create') }}" class="btn mb-4">Add Vet Clinic</a>

            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Contact</th><th>Hours</th><th>Emergency</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($clinics as $clinic)
                        <tr>
                            <td>{{ $clinic->VET_ID }}</td>
                            <td>{{ $clinic->VET_Name }}</td>
                            <td>{{ $clinic->VET_ContactNumber }}</td>
                            <td>{{ $clinic->VET_OperatingHours }}</td>
                            <td>{{ $clinic->VET_EmergencyService ? 'Yes' : 'No' }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('vet-clinics.show', $clinic->VET_ID) }}" class="link">Show</a>
                                    <a href="{{ route('vet-clinics.edit', $clinic->VET_ID) }}" class="link">Edit</a>
                                    <form action="{{ route('vet-clinics.destroy', $clinic->VET_ID) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this vet clinic?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-gray-500">No records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
