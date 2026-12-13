<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Report Types | {{ $type->TYPE_Name }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <dl class="detail">
                <dt>Type ID</dt><dd>{{ $type->TYPE_ID }}</dd>
                <dt>Name</dt><dd>{{ $type->TYPE_Name }}</dd>
                <dt>Description</dt><dd>{{ $type->TYPE_Description }}</dd>
                <dt>Number of reports</dt><dd>{{ $type->reports_count }}</dd>
            </dl>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('report-types.edit', $type->TYPE_ID) }}" class="btn">Edit</a>
            <a href="{{ route('report-types.index') }}" class="btn-secondary">Back to Report Types</a>
        </div>
    </div>
</x-app-layout>
