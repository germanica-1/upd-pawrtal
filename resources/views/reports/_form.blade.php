{{-- Shared fields for reports/create and reports/edit. $report is null when creating. --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="TYPE_ID" class="label">Report Category *</label>
        <select name="TYPE_ID" id="TYPE_ID" class="input" required>
            <option value="">Choose…</option>
            @foreach ($types as $type)
                <option value="{{ $type->TYPE_ID }}" @selected(old('TYPE_ID', $report?->TYPE_ID) == $type->TYPE_ID)>{{ $type->TYPE_Name }}</option>
            @endforeach
        </select>
        @error('TYPE_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ANI_ID" class="label">Animal (if known)</label>
        <select name="ANI_ID" id="ANI_ID" class="input">
            <option value="">Unknown / not listed</option>
            @foreach ($pets as $pet)
                <option value="{{ $pet->ANI_ID }}" @selected(old('ANI_ID', $report?->ANI_ID ?? $selectedAnimal ?? null) == $pet->ANI_ID)>{{ $pet->ANI_Name }} ({{ $pet->code }}, {{ $pet->ANI_Species }})</option>
            @endforeach
        </select>
        @error('ANI_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="LOC_ID" class="label">Location *</label>
        <select name="LOC_ID" id="LOC_ID" class="input" required>
            <option value="">Choose…</option>
            @foreach ($locations as $location)
                <option value="{{ $location->LOC_ID }}" @selected(old('LOC_ID', $report?->LOC_ID) == $location->LOC_ID)>{{ $location->LOC_Name }}</option>
            @endforeach
        </select>
        @error('LOC_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="REP_Date" class="label">Date and Time *</label>
        <input type="datetime-local" name="REP_Date" id="REP_Date" value="{{ old('REP_Date', ($report?->REP_Date ?? now())->format('Y-m-d\TH:i')) }}" class="input" required>
        @error('REP_Date') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="REP_Details" class="label">Details *</label>
        <textarea name="REP_Details" id="REP_Details" rows="4" class="input" required>{{ old('REP_Details', $report?->REP_Details) }}</textarea>
        @error('REP_Details') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="REP_Photo" class="label">Photo Attachment (optional)</label>
        <input type="file" name="REP_Photo" id="REP_Photo" accept="image/*" class="mt-1 block text-sm">
        @error('REP_Photo') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>
