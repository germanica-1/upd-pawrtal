{{-- Shared fields for health-records/create and edit. $record is null when creating. --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="ANI_ID" class="label">Animal *</label>
        <select name="ANI_ID" id="ANI_ID" class="input" required>
            <option value="">Choose…</option>
            @foreach ($pets as $pet)
                <option value="{{ $pet->ANI_ID }}" @selected(old('ANI_ID', $record?->ANI_ID ?? $selectedAnimal ?? null) == $pet->ANI_ID)>{{ $pet->ANI_Name }} ({{ $pet->code }})</option>
            @endforeach
        </select>
        @error('ANI_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="VET_ID" class="label">Vet Clinic</label>
        <select name="VET_ID" id="VET_ID" class="input">
            <option value="">—</option>
            @foreach ($clinics as $clinic)
                <option value="{{ $clinic->VET_ID }}" @selected(old('VET_ID', $record?->VET_ID) == $clinic->VET_ID)>{{ $clinic->VET_Name }}</option>
            @endforeach
        </select>
        @error('VET_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="HLT_VaccinationStatus" class="label">Vaccinated? *</label>
        <select name="HLT_VaccinationStatus" id="HLT_VaccinationStatus" class="input" required>
            @foreach (['Vaccinated', 'Not Vaccinated'] as $option)
                <option @selected(old('HLT_VaccinationStatus', $record?->HLT_VaccinationStatus) === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('HLT_VaccinationStatus') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="HLT_HealthStatus" class="label">Healthy or Sick? *</label>
        <select name="HLT_HealthStatus" id="HLT_HealthStatus" class="input" required>
            @foreach (['Healthy', 'Sick'] as $option)
                <option @selected(old('HLT_HealthStatus', $record?->HLT_HealthStatus) === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('HLT_HealthStatus') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="HLT_VaccineType" class="label">Vaccine Type</label>
        <input type="text" name="HLT_VaccineType" id="HLT_VaccineType" value="{{ old('HLT_VaccineType', $record?->HLT_VaccineType) }}" class="input">
        @error('HLT_VaccineType') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="HLT_VaccinationDate" class="label">Vaccination Date</label>
        <input type="date" name="HLT_VaccinationDate" id="HLT_VaccinationDate" value="{{ old('HLT_VaccinationDate', $record?->HLT_VaccinationDate?->toDateString()) }}" class="input">
        @error('HLT_VaccinationDate') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="HLT_DateRecorded" class="label">Date Recorded *</label>
        <input type="date" name="HLT_DateRecorded" id="HLT_DateRecorded" value="{{ old('HLT_DateRecorded', $record?->HLT_DateRecorded?->toDateString() ?? now()->toDateString()) }}" class="input" required>
        @error('HLT_DateRecorded') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2 mt-6">
        <input type="checkbox" name="HLT_SterilizationStatus" id="HLT_SterilizationStatus" value="1" class="rounded border-gray-300 text-green-700" @checked(old('HLT_SterilizationStatus', $record?->HLT_SterilizationStatus))>
        <label for="HLT_SterilizationStatus" class="label">Neutered / spayed</label>
    </div>

    <div class="md:col-span-2">
        <label for="HLT_TreatmentDetails" class="label">Treatment Details</label>
        <textarea name="HLT_TreatmentDetails" id="HLT_TreatmentDetails" rows="3" class="input">{{ old('HLT_TreatmentDetails', $record?->HLT_TreatmentDetails) }}</textarea>
        @error('HLT_TreatmentDetails') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>
