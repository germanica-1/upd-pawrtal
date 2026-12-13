<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Report Types | Edit Report Type</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('report-types.update', $type->TYPE_ID) }}" method="POST" class="space-y-4 max-w-2xl">
                @csrf
                @method('PUT')

                <div>
                    <label for="TYPE_Name" class="label">Type Name *</label>
                    <input type="text" name="TYPE_Name" id="TYPE_Name" value="{{ old('TYPE_Name', $type?->TYPE_Name) }}" class="input" required>
                    @error('TYPE_Name') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="TYPE_Description" class="label">Description</label>
                    <textarea name="TYPE_Description" id="TYPE_Description" rows="3" class="input">{{ old('TYPE_Description', $type?->TYPE_Description) }}</textarea>
                    @error('TYPE_Description') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('report-types.show', $type->TYPE_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
