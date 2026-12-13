<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Vet Clinics | {{ $clinic->VET_Name }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <dl class="detail">
                <dt>Clinic ID</dt><dd>{{ $clinic->VET_ID }}</dd>
                <dt>Name</dt><dd>{{ $clinic->VET_Name }}</dd>
                <dt>Address</dt><dd>{{ $clinic->VET_Address }}</dd>
                <dt>Contact Number</dt><dd>{{ $clinic->VET_ContactNumber }}</dd>
                <dt>Email</dt><dd>{{ $clinic->VET_Email }}</dd>
                <dt>Operating Hours</dt><dd>{{ $clinic->VET_OperatingHours }}</dd>
                <dt>Doctor</dt><dd>{{ $clinic->VET_DoctorName }}</dd>
                <dt>Emergency Service</dt><dd>{{ $clinic->VET_EmergencyService ? 'Yes' : 'No' }}</dd>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('vet-clinics.edit', $clinic->VET_ID) }}" class="btn">Edit</a>
            <a href="{{ route('vet-clinics.index') }}" class="btn-secondary">Back to Vet Clinics</a>
        </div>
    </div>
</x-app-layout>
