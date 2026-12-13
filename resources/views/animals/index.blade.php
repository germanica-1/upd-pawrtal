<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Animal Directory</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form method="GET" action="{{ route('animals.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                <div class="md:col-span-2">
                    <label for="search" class="label">Search (name, ID e.g. ANI-0001, color, markings)</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="input">
                </div>
                <div>
                    <label for="species" class="label">Species</label>
                    <select name="species" id="species" class="input">
                        <option value="">All</option>
                        @foreach ($speciesList as $species)
                            <option @selected(request('species') === $species)>{{ $species }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="label">Status</label>
                    <select name="status" id="status" class="input">
                        <option value="">All</option>
                        @foreach ($statuses as $status)
                            <option @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="location" class="label">Location</label>
                    <select name="location" id="location" class="input">
                        <option value="">All</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->LOC_ID }}" @selected(request('location') == $location->LOC_ID)>{{ $location->LOC_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-5 flex flex-wrap gap-3">
                    <button type="submit" class="btn">Search</button>
                    <a href="{{ route('animals.index') }}" class="btn-secondary">Clear</a>
                    @if (Auth::user()->hasRole('Admin', 'Volunteer'))
                        <a href="{{ route('animals.create') }}" class="btn ml-auto">Register Animal</a>
                    @endif
                </div>
            </form>
        </div>

        <p class="text-sm text-gray-600">{{ $pets->total() }} {{ Str::plural('animal', $pets->total()) }} found</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse ($pets as $pet)
                <div class="bg-white shadow-sm rounded-lg overflow-hidden flex flex-col">
                    <a href="{{ route('animals.show', $pet->ANI_ID) }}" class="block aspect-[4/3] overflow-hidden bg-gray-100">
                        @if ($pet->ANI_Photo)
                            <img src="{{ asset('storage/'.$pet->ANI_Photo) }}" alt="Photo of {{ $pet->ANI_Name }}" loading="lazy" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full flex items-center justify-center text-gray-400">No photo</div>
                        @endif
                    </a>
                    <div class="p-4 flex-1 flex flex-col gap-1 text-sm">
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('animals.show', $pet->ANI_ID) }}" class="text-base font-semibold text-gray-900 hover:text-green-800">{{ $pet->ANI_Name }}</a>
                            <x-status-badge :status="$pet->ANI_Status" />
                        </div>
                        <div class="text-gray-500">{{ $pet->code }}</div>
                        <div>{{ $pet->ANI_Species }} · {{ $pet->ANI_Sex ?? 'Unknown sex' }} · {{ $pet->age !== null ? $pet->age.' yr' : 'age unknown' }}</div>
                        <div class="text-gray-600">{{ $pet->location?->LOC_Name ?? 'No location' }}</div>

                        <div class="mt-auto pt-3 flex items-center gap-3">
                            <a href="{{ route('animals.show', $pet->ANI_ID) }}" class="link">Show</a>
                            @if (Auth::user()->hasRole('Admin', 'Volunteer'))
                                <a href="{{ route('animals.edit', $pet->ANI_ID) }}" class="link">Edit</a>
                            @endif
                            @if (Auth::user()->hasRole('Admin'))
                                <form action="{{ route('animals.destroy', $pet->ANI_ID) }}" method="POST" onsubmit="return confirm('Delete this animal and its health records?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-danger">Delete</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="card sm:col-span-2 lg:col-span-3 xl:col-span-4 text-gray-500">No animals match your search.</div>
            @endforelse
        </div>

        <div>{{ $pets->links() }}</div>
    </div>
</x-app-layout>
