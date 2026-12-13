<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Locations | Edit Location</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('locations.update', $location->LOC_ID) }}" method="POST" class="space-y-4 max-w-2xl">
                @csrf
                @method('PUT')

                <div>
                    <label for="LOC_Name" class="label">Location Name *</label>
                    <input type="text" name="LOC_Name" id="LOC_Name" value="{{ old('LOC_Name', $location?->LOC_Name) }}" class="input" required>
                    @error('LOC_Name') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="LOC_Description" class="label">Description</label>
                    <textarea name="LOC_Description" id="LOC_Description" rows="3" class="input">{{ old('LOC_Description', $location?->LOC_Description) }}</textarea>
                    @error('LOC_Description') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('locations.show', $location->LOC_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
