<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Animal Directory | Edit {{ $pet->ANI_Name }} ({{ $pet->code }})</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('animals.update', $pet->ANI_ID) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                @include('animals._form')

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="{{ route('animals.show', $pet->ANI_ID) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
