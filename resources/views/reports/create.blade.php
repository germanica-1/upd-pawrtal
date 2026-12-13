<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Reports | Submit a Report</h2>
    </x-slot>

    <div class="page">
        <div class="card">
            <p class="text-sm text-gray-600 mb-4">Reports start as <strong>Pending</strong> and are validated by a volunteer or admin.</p>
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @include('reports._form', ['report' => null])

                <div class="flex gap-3">
                    <button type="submit" class="btn">Submit Report</button>
                    <a href="{{ route('reports.index') }}" class="btn-secondary">Back to Reports</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
