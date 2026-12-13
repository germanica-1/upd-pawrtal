<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Dashboard</h2>
    </x-slot>

    <div class="page">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Total Animals', $totalAnimals, route('animals.index')],
                ['Pending Reports', $pendingReports, route('reports.index', ['status' => 'Pending'])],
                ['Under Treatment', $underTreatment, route('animals.index', ['status' => 'Under Treatment'])],
                ['Adopted Animals', $adopted, route('animals.index', ['status' => 'Adopted'])],
            ] as [$label, $value, $url])
                <div class="card !p-4 sm:!p-6">
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                    <div class="text-2xl sm:text-3xl font-bold text-green-800">{{ $value }}</div>
                    <a href="{{ $url }}" class="link text-sm">View details</a>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.create') }}" class="btn">Submit a Report</a>
            <a href="{{ route('animals.index') }}" class="btn-secondary">Browse Animals</a>
            @if (Auth::user()->hasRole('Admin', 'Volunteer'))
                <a href="{{ route('animals.create') }}" class="btn-secondary">Register Animal</a>
                <a href="{{ route('analytics.index') }}" class="btn-secondary">View Analytics</a>
            @endif
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="card overflow-x-auto">
                <h3 class="font-semibold mb-3">{{ Auth::user()->hasRole('Admin', 'Volunteer') ? 'Recent Reports' : 'My Recent Reports' }}</h3>
                <table class="table">
                    <thead><tr><th>ID</th><th>Type</th><th>Location</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($recentReports as $report)
                            <tr>
                                <td><a class="link" href="{{ route('reports.show', $report->REP_ID) }}">RPT-{{ $report->REP_ID }}</a></td>
                                <td>{{ $report->type?->TYPE_Name }}</td>
                                <td>{{ $report->location?->LOC_Name }}</td>
                                <td>{{ $report->REP_Date->format('M d, Y') }}</td>
                                <td><x-status-badge :status="$report->REP_Status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-gray-500">No reports yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <a href="{{ route('reports.index') }}" class="link text-sm mt-3 inline-block">View all reports</a>
            </div>

            <div class="card overflow-x-auto">
                <h3 class="font-semibold mb-3">Recently Registered Animals</h3>
                <table class="table">
                    <thead><tr><th>Photo</th><th>Name</th><th>Species</th><th>Location</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($recentAnimals as $pet)
                            <tr>
                                <td>
                                    @if ($pet->ANI_Photo)
                                        <img src="{{ asset('storage/'.$pet->ANI_Photo) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                                    @endif
                                </td>
                                <td><a class="link" href="{{ route('animals.show', $pet->ANI_ID) }}">{{ $pet->ANI_Name }}</a></td>
                                <td>{{ $pet->ANI_Species }}</td>
                                <td>{{ $pet->location?->LOC_Name }}</td>
                                <td><x-status-badge :status="$pet->ANI_Status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-gray-500">No animals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
