<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Locations | {{ $location->LOC_Name }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <dl class="detail">
                <dt>Location ID</dt><dd>{{ $location->LOC_ID }}</dd>
                <dt>Name</dt><dd>{{ $location->LOC_Name }}</dd>
                <dt>Description</dt><dd>{{ $location->LOC_Description }}</dd>
                <dt>Animals here</dt><dd>{{ $location->pets->pluck('ANI_Name')->join(', ') ?: 'None' }}</dd>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('locations.edit', $location->LOC_ID) }}" class="btn">Edit</a>
            <a href="{{ route('locations.index') }}" class="btn-secondary">Back to Locations</a>
        </div>
    </div>
</x-app-layout>
