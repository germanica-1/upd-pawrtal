<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Reports | RPT-{{ $report->REP_ID }}</h2>
    </x-slot>

    <div class="page">
        <div class="card md:flex gap-6">
            <dl class="detail flex-1">
                <dt>Report ID</dt><dd>RPT-{{ $report->REP_ID }}</dd>
                <dt>Category</dt><dd>{{ $report->type?->TYPE_Name }}</dd>
                <dt>Animal</dt>
                <dd>
                    @if ($report->pet)
                        <a class="link" href="{{ route('animals.show', $report->pet->ANI_ID) }}">{{ $report->pet->ANI_Name }} ({{ $report->pet->code }})</a>
                    @else
                        Unknown
                    @endif
                </dd>
                <dt>Location</dt><dd>{{ $report->location?->LOC_Name ?? '—' }}</dd>
                <dt>Date</dt><dd>{{ $report->REP_Date->format('M d, Y g:i A') }}</dd>
                <dt>Reported By</dt><dd>{{ $report->user?->name ?? '—' }}</dd>
                <dt>Status</dt><dd><x-status-badge :status="$report->REP_Status" /></dd>
                <dt>Details</dt><dd class="whitespace-pre-line">{{ $report->REP_Details }}</dd>
            </dl>
            @if ($report->REP_Photo)
                <img src="{{ asset('storage/'.$report->REP_Photo) }}" alt="Report photo" class="w-full md:w-80 max-h-96 mt-4 md:mt-0 rounded-lg object-cover">
            @endif
        </div>

        <div class="flex gap-3">
            @if (Auth::user()->hasRole('Admin', 'Volunteer'))
                <a href="{{ route('reports.edit', $report->REP_ID) }}" class="btn">Edit / Validate</a>
            @endif
            <a href="{{ route('reports.index') }}" class="btn-secondary">Back to Reports</a>
        </div>
    </div>
</x-app-layout>
