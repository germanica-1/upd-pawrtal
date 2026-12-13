<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Health Records</h2>
    </x-slot>

    <div class="page">
        <div class="card overflow-x-auto">
            <a href="{{ route('health-records.create') }}" class="btn mb-4">Add Health Record</a>

            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Animal</th><th>Date Recorded</th><th>Vaccination</th><th>Sterilized</th><th>Health</th><th>Clinic</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record->HLT_ID }}</td>
                            <td><a class="link" href="{{ route('animals.show', $record->ANI_ID) }}">{{ $record->pet?->ANI_Name }}</a></td>
                            <td>{{ $record->HLT_DateRecorded->format('M d, Y') }}</td>
                            <td><x-status-badge :status="$record->HLT_VaccinationStatus" /></td>
                            <td>{{ $record->HLT_SterilizationStatus ? 'Yes' : 'No' }}</td>
                            <td><x-status-badge :status="$record->HLT_HealthStatus" /></td>
                            <td>{{ $record->vetClinic?->VET_Name ?? '—' }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('health-records.show', $record->HLT_ID) }}" class="link">Show</a>
                                    <a href="{{ route('health-records.edit', $record->HLT_ID) }}" class="link">Edit</a>
                                    @if (Auth::user()->hasRole('Admin'))
                                        <form action="{{ route('health-records.destroy', $record->HLT_ID) }}" method="POST" onsubmit="return confirm('Delete this health record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-gray-500">No health records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $records->links() }}</div>
        </div>
    </div>
</x-app-layout>
