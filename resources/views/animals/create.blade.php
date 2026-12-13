<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Animal Directory | Register Animal</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('animals.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @include('animals._form', ['pet' => null])

                <div class="flex gap-3">
                    <button type="submit" class="btn">Register Animal</button>
                    <a href="{{ route('animals.index') }}" class="btn-secondary">Back to Directory</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
