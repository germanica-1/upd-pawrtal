<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Reports | Edit / Validate RPT-{{ $report->REP_ID }}</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('reports.update', $report->REP_ID) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="max-w-xs">
                    <label for="REP_Status" class="label">Validation Status *</label>
                    <select name="REP_Status" id="REP_Status" class="input" required>
                        @foreach ($statuses as $status)
                            <option @selected(old('REP_Status', $report->REP_Status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    @error('REP_Status') <p class="error">{{ $message }}</p> @enderror
                </div>

                @include('reports._form')

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('reports.show', $report->REP_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
