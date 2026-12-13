@props(['status'])

@php
    $color = match ($status) {
        'Healthy', 'Validated', 'Vaccinated' => 'badge-green',
        'Under Treatment', 'Pending' => 'badge-yellow',
        'Missing', 'Rejected', 'Sick', 'Not Vaccinated' => 'badge-red',
        'Adopted' => 'badge-blue',
        default => '',
    };
@endphp

<span class="badge {{ $color }}">{{ $status ?? '—' }}</span>
