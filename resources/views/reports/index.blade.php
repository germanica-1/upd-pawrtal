<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">{{ Auth::user()->hasRole('Admin', 'Volunteer') ? 'Reports' : 'My Reports' }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label for="type" class="label">Category</label>
                    <select name="type" id="type" class="input">
                        <option value="">All</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->TYPE_ID }}" @selected(request('type') == $type->TYPE_ID)>{{ $type->TYPE_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="label">Status</label>
                    <select name="status" id="status" class="input">
                        <option value="">All</option>
                        @foreach ($statuses as $status)
                            <option @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn">Filter</button>
                <a href="{{ route('reports.index') }}" class="btn-secondary">Clear</a>
                <a href="{{ route('reports.create') }}" class="btn ml-auto">Submit a Report</a>
            </form>
        </div>

        <div class="card overflow-x-auto">
            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Category</th><th>Animal</th><th>Location</th><th>Date</th><th>Reported By</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>RPT-{{ $report->REP_ID }}</td>
                            <td>{{ $report->type?->TYPE_Name }}</td>
                            <td>{{ $report->pet?->ANI_Name ?? 'Unknown' }}</td>
                            <td>{{ $report->location?->LOC_Name }}</td>
                            <td>{{ $report->REP_Date->format('M d, Y g:i A') }}</td>
                            <td>{{ $report->user?->name ?? '—' }}</td>
                            <td><x-status-badge :status="$report->REP_Status" /></td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('reports.show', $report->REP_ID) }}" class="link">Show</a>
                                    @if (Auth::user()->hasRole('Admin', 'Volunteer'))
                                        <a href="{{ route('reports.edit', $report->REP_ID) }}" class="link">Edit / Validate</a>
                                    @endif
                                    @if (Auth::user()->hasRole('Admin'))
                                        <form action="{{ route('reports.destroy', $report->REP_ID) }}" method="POST" onsubmit="return confirm('Delete this report?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-gray-500">No reports found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $reports->links() }}</div>
        </div>
    </div>
</x-app-layout>
