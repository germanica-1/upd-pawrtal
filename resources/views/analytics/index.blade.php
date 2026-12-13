<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Reports and Analytics</h2>
    </x-slot>

    <div class="page">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('analytics.export') }}" class="btn">Download CSV</a>
            <span class="text-sm text-gray-500">Generated {{ now()->format('M d, Y g:i A') }}</span>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Total Registered Animals', $stats['total']],
                ['Adopted Animals', $stats['adopted']],
                ['Adoption Rate', $stats['adoptionRate'].'%'],
                ['Total Incident Reports', $stats['totalReports']],
            ] as [$label, $value])
                <div class="card">
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                    <div class="text-3xl font-bold text-green-800">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            @foreach ($stats['sections'] as $title => $rows)
                @php($max = max(1, $rows->max() ?? 0))
                <div class="card">
                    <h3 class="font-semibold mb-3">{{ $title }}</h3>
                    <div class="space-y-2">
                        @forelse ($rows as $label => $count)
                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-32 shrink-0 truncate" title="{{ $label }}">{{ $label }}</div>
                                <div class="flex-1 bg-gray-100 rounded h-4">
                                    <div class="bg-green-600 h-4 rounded" style="width: {{ $count / $max * 100 }}%"></div>
                                </div>
                                <div class="w-10 text-right font-medium">{{ $count }}</div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No data yet.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
