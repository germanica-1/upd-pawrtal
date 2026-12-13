<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Vet Clinics | Edit Vet Clinic</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('vet-clinics.update', $clinic->VET_ID) }}" method="POST" class="space-y-4 max-w-2xl">
                @csrf
                @method('PUT')

                <div>
                    <label for="VET_Name" class="label">Clinic Name *</label>
                    <input type="text" name="VET_Name" id="VET_Name" value="{{ old('VET_Name', $clinic?->VET_Name) }}" class="input" required>
                    @error('VET_Name') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="VET_Address" class="label">Address</label>
                    <textarea name="VET_Address" id="VET_Address" rows="3" class="input">{{ old('VET_Address', $clinic?->VET_Address) }}</textarea>
                    @error('VET_Address') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="VET_ContactNumber" class="label">Contact Number</label>
                    <input type="text" name="VET_ContactNumber" id="VET_ContactNumber" value="{{ old('VET_ContactNumber', $clinic?->VET_ContactNumber) }}" class="input">
                    @error('VET_ContactNumber') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="VET_Email" class="label">Email</label>
                    <input type="email" name="VET_Email" id="VET_Email" value="{{ old('VET_Email', $clinic?->VET_Email) }}" class="input">
                    @error('VET_Email') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="VET_OperatingHours" class="label">Operating Hours</label>
                    <input type="text" name="VET_OperatingHours" id="VET_OperatingHours" value="{{ old('VET_OperatingHours', $clinic?->VET_OperatingHours) }}" class="input">
                    @error('VET_OperatingHours') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="VET_DoctorName" class="label">Doctor Name</label>
                    <input type="text" name="VET_DoctorName" id="VET_DoctorName" value="{{ old('VET_DoctorName', $clinic?->VET_DoctorName) }}" class="input">
                    @error('VET_DoctorName') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="VET_EmergencyService" id="VET_EmergencyService" value="1" class="rounded border-gray-300 text-green-700" @checked(old('VET_EmergencyService', $clinic?->VET_EmergencyService))>
                    <label for="VET_EmergencyService" class="label">Offers emergency service</label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('vet-clinics.show', $clinic->VET_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
