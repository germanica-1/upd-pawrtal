{{-- Shared fields for animals/create and animals/edit. $pet is null when creating. --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach ([
        ['ANI_Name', 'Name', 'text', true],
        ['ANI_Species', 'Species (e.g. Cat, Dog)', 'text', true],
        ['ANI_Breed', 'Breed', 'text', false],
        ['ANI_BirthYear', 'Estimated Birth Year', 'number', false],
        ['ANI_Color', 'Color', 'text', false],
        ['ANI_Markings', 'Markings', 'text', false],
        ['ANI_Size', 'Size', 'text', false],
        ['ANI_Personality', 'Personality', 'text', false],
    ] as [$field, $label, $type, $required])
        <div>
            <label for="{{ $field }}" class="label">{{ $label }}{{ $required ? ' *' : '' }}</label>
            <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $pet?->$field) }}" class="input" @required($required)>
            @error($field) <p class="error">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <div>
        <label for="ANI_Sex" class="label">Sex</label>
        <select name="ANI_Sex" id="ANI_Sex" class="input">
            <option value="">—</option>
            @foreach ($sexes as $sex)
                <option @selected(old('ANI_Sex', $pet?->ANI_Sex) === $sex)>{{ $sex }}</option>
            @endforeach
        </select>
        @error('ANI_Sex') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ANI_Status" class="label">Current Status *</label>
        <select name="ANI_Status" id="ANI_Status" class="input" required>
            @foreach ($statuses as $status)
                <option @selected(old('ANI_Status', $pet?->ANI_Status ?? 'Healthy') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('ANI_Status') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="LOC_ID" class="label">Campus Location</label>
        <select name="LOC_ID" id="LOC_ID" class="input">
            <option value="">—</option>
            @foreach ($locations as $location)
                <option value="{{ $location->LOC_ID }}" @selected(old('LOC_ID', $pet?->LOC_ID) == $location->LOC_ID)>{{ $location->LOC_Name }}</option>
            @endforeach
        </select>
        @error('LOC_ID') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ANI_RegistrationDate" class="label">Registration Date</label>
        <input type="date" name="ANI_RegistrationDate" id="ANI_RegistrationDate" value="{{ old('ANI_RegistrationDate', $pet?->ANI_RegistrationDate?->toDateString() ?? now()->toDateString()) }}" class="input">
        @error('ANI_RegistrationDate') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="ANI_Description" class="label">Physical Description</label>
        <textarea name="ANI_Description" id="ANI_Description" rows="3" class="input">{{ old('ANI_Description', $pet?->ANI_Description) }}</textarea>
        @error('ANI_Description') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="ANI_Photo" class="label">Photograph {{ $pet?->ANI_Photo ? '(leave empty to keep current photo)' : '' }}</label>
        <input type="file" name="ANI_Photo" id="ANI_Photo" accept="image/*" class="mt-1 block text-sm">
        @error('ANI_Photo') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>
