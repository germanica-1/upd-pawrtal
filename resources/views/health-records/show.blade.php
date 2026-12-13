<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Health Records | Record #{{ $record->HLT_ID }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <dl class="detail">
                <dt>Animal</dt><dd><a class="link" href="{{ route('animals.show', $record->ANI_ID) }}">{{ $record->pet?->ANI_Name }} ({{ $record->pet?->code }})</a></dd>
                <dt>Date Recorded</dt><dd>{{ $record->HLT_DateRecorded->format('M d, Y') }}</dd>
                <dt>Vaccinated?</dt><dd><x-status-badge :status="$record->HLT_VaccinationStatus" /></dd>
                <dt>Vaccine Type / Date</dt><dd>{{ $record->HLT_VaccineType ?? '—' }} {{ $record->HLT_VaccinationDate ? '('.$record->HLT_VaccinationDate->format('M d, Y').')' : '' }}</dd>
                <dt>Neutered / Spayed?</dt><dd>{{ $record->HLT_SterilizationStatus ? 'Yes' : 'No' }}</dd>
                <dt>Health Status</dt><dd><x-status-badge :status="$record->HLT_HealthStatus" /></dd>
                <dt>Vet Clinic</dt><dd>{{ $record->vetClinic?->VET_Name ?? '—' }}</dd>
                <dt>Recorded By</dt><dd>{{ $record->user?->name ?? '—' }}</dd>
                <dt>Treatment Details</dt><dd class="whitespace-pre-line">{{ $record->HLT_TreatmentDetails ?? '—' }}</dd>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('health-records.edit', $record->HLT_ID) }}" class="btn">Edit</a>
            <a href="{{ route('health-records.index') }}" class="btn-secondary">Back to Health Records</a>
        </div>
    </div>
</x-app-layout>
