<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Animal Profile | {{ $pet->ANI_Name }}</h2>
    </x-slot>

    @php($health = $pet->latestHealthRecord)
    @php($canManage = Auth::user()->hasRole('Admin', 'Volunteer'))

    <div class="page">
        <div class="card md:flex gap-6">
            <div class="md:w-80 shrink-0 mb-4 md:mb-0">
                @if ($pet->ANI_Photo)
                    <img src="{{ asset('storage/'.$pet->ANI_Photo) }}" alt="Photo of {{ $pet->ANI_Name }}" class="w-full max-h-96 rounded-lg object-cover">
                @else
                    <div class="w-full h-48 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">No photo</div>
                @endif
            </div>

            <dl class="detail flex-1">
                <dt>Animal ID</dt><dd>{{ $pet->code }}</dd>
                <dt>Name</dt><dd>{{ $pet->ANI_Name }}</dd>
                <dt>Species and Breed</dt><dd>{{ $pet->ANI_Species }}{{ $pet->ANI_Breed ? ' — '.$pet->ANI_Breed : '' }}</dd>
                <dt>Sex</dt><dd>{{ $pet->ANI_Sex ?? '—' }}</dd>
                <dt>Estimated Birth Year / Age</dt><dd>{{ $pet->ANI_BirthYear ?? '—' }}{{ $pet->age !== null ? ' ('.$pet->age.' years old)' : '' }}</dd>
                <dt>Physical Description</dt>
                <dd>
                    {{ $pet->ANI_Description }}
                    <div class="text-gray-500">Color: {{ $pet->ANI_Color ?? '—' }} · Markings: {{ $pet->ANI_Markings ?? '—' }} · Size: {{ $pet->ANI_Size ?? '—' }}</div>
                </dd>
                <dt>Personality</dt><dd>{{ $pet->ANI_Personality ?? '—' }}</dd>
                <dt>Registration Date</dt><dd>{{ $pet->ANI_RegistrationDate?->format('M d, Y') ?? '—' }}</dd>
                <dt>Current Status</dt><dd><x-status-badge :status="$pet->ANI_Status" /></dd>
                <dt>Recorded Campus Location</dt><dd>{{ $pet->location?->LOC_Name ?? '—' }}</dd>
                <dt>Vaccinated?</dt><dd>{{ $health ? $health->HLT_VaccinationStatus : 'No record' }}</dd>
                <dt>Neutered / Spayed?</dt><dd>{{ $health ? ($health->HLT_SterilizationStatus ? 'Yes' : 'No') : 'No record' }}</dd>
                <dt>Health Status</dt><dd>@if ($health)<x-status-badge :status="$health->HLT_HealthStatus" />@else No record @endif</dd>
            </dl>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.create', ['animal' => $pet->ANI_ID]) }}" class="btn">Report about {{ $pet->ANI_Name }}</a>
            @if ($canManage)
                <a href="{{ route('animals.edit', $pet->ANI_ID) }}" class="btn-secondary">Edit / Change Status</a>
                <a href="{{ route('health-records.create', ['animal' => $pet->ANI_ID]) }}" class="btn-secondary">Add Health Record</a>
            @endif
            <a href="{{ route('animals.index') }}" class="btn-secondary">Back to Directory</a>
        </div>

        @if ($canManage)
            <div class="card overflow-x-auto">
                <h3 class="font-semibold mb-3">Health Records</h3>
                <table class="table">
                    <thead><tr><th>Date</th><th>Vaccination</th><th>Vaccine</th><th>Sterilized</th><th>Health</th><th>Clinic</th><th>Treatment</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($pet->healthRecords->sortByDesc('HLT_DateRecorded') as $record)
                            <tr>
                                <td>{{ $record->HLT_DateRecorded->format('M d, Y') }}</td>
                                <td><x-status-badge :status="$record->HLT_VaccinationStatus" /></td>
                                <td>{{ $record->HLT_VaccineType ?? '—' }}</td>
                                <td>{{ $record->HLT_SterilizationStatus ? 'Yes' : 'No' }}</td>
                                <td><x-status-badge :status="$record->HLT_HealthStatus" /></td>
                                <td>{{ $record->vetClinic?->VET_Name ?? '—' }}</td>
                                <td class="wrap">{{ $record->HLT_TreatmentDetails }}</td>
                                <td><a class="link" href="{{ route('health-records.show', $record->HLT_ID) }}">Show</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-gray-500">No health records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card overflow-x-auto">
                <h3 class="font-semibold mb-3">Reports about {{ $pet->ANI_Name }}</h3>
                <table class="table">
                    <thead><tr><th>ID</th><th>Type</th><th>Date</th><th>Status</th><th>Details</th></tr></thead>
                    <tbody>
                        @forelse ($pet->reports->sortByDesc('REP_Date') as $report)
                            <tr>
                                <td><a class="link" href="{{ route('reports.show', $report->REP_ID) }}">RPT-{{ $report->REP_ID }}</a></td>
                                <td>{{ $report->type?->TYPE_Name }}</td>
                                <td>{{ $report->REP_Date->format('M d, Y') }}</td>
                                <td><x-status-badge :status="$report->REP_Status" /></td>
                                <td class="wrap">{{ Str::limit($report->REP_Details, 80) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-gray-500">No reports yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
