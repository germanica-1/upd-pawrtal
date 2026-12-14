@props(['locations', 'selected' => null, 'required' => false, 'placeholder' => '—'])

@php($choice = (string) old('LOC_ID', $selected))

<div x-data="{ choice: @js($choice) }">
    <select name="LOC_ID" id="LOC_ID" class="input" x-model="choice" @required($required)>
        <option value="">{{ $placeholder }}</option>
        @foreach ($locations as $location)
            <option value="{{ $location->LOC_ID }}" @selected($choice === (string) $location->LOC_ID)>{{ $location->LOC_Name }}</option>
        @endforeach
        <option value="new" @selected($choice === 'new')>+ Add new location…</option>
    </select>

    <div x-show="choice === 'new'" x-cloak class="mt-2">
        <label for="new_location" class="sr-only">New location name</label>
        <input type="text" name="new_location" id="new_location" value="{{ old('new_location') }}" maxlength="100"
               placeholder="e.g. Main Library steps" class="input" :required="choice === 'new'" :disabled="choice !== 'new'">
    </div>
    @error('LOC_ID') <p class="error">{{ $message }}</p> @enderror
    @error('new_location') <p class="error">{{ $message }}</p> @enderror
</div>
