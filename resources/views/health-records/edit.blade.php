<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Health Records | Edit Record #{{ $record->HLT_ID }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('health-records.update', $record->HLT_ID) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                @include('health-records._form')

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('health-records.show', $record->HLT_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
