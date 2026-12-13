<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Health Records | Add Health Record</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <form action="{{ route('health-records.store') }}" method="POST" class="space-y-4">
                @csrf
                @include('health-records._form', ['record' => null])

                <div class="flex gap-3">
                    <button type="submit" class="btn">Save Health Record</button>
                    <a href="{{ route('health-records.index') }}" class="btn-secondary">Back to Health Records</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
