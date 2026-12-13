@php
    $user = Auth::user();
    $links = [
        ['Dashboard', 'dashboard', 'dashboard', true],
        ['Animal Directory', 'animals.index', 'animals.*', true],
        ['Reports', 'reports.index', 'reports.*', true],
        ['Health Records', 'health-records.index', 'health-records.*', $user->hasRole('Admin', 'Volunteer')],
        ['Analytics', 'analytics.index', 'analytics.*', $user->hasRole('Admin', 'Volunteer')],
        ['Locations', 'locations.index', 'locations.*', $user->hasRole('Admin')],
        ['Report Types', 'report-types.index', 'report-types.*', $user->hasRole('Admin')],
        ['Vet Clinics', 'vet-clinics.index', 'vet-clinics.*', $user->hasRole('Admin')],
        ['Users', 'users.index', 'users.*', $user->hasRole('Admin')],
        ['Roles', 'roles.index', 'roles.*', $user->hasRole('Admin')],
    ];
@endphp

<nav :class="{ 'block': open, 'hidden': ! open }" class="hidden md:block md:w-64 md:shrink-0 bg-green-800 text-white md:min-h-screen">
    <div class="px-5 py-5 border-b border-green-700">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.svg') }}" alt="" class="h-10 w-10 shrink-0 rounded-full ring-2 ring-green-600">
            <div>
                <div class="text-base font-semibold leading-tight whitespace-nowrap">UP Diliman Paw-rtal</div>
                <div class="text-xs text-green-200">Campus Animal Tracking and Monitoring System</div>
            </div>
        </a>
    </div>

    <ul class="py-3 space-y-1">
        @foreach ($links as [$label, $route, $pattern, $visible])
            @if ($visible)
                <li>
                    <a href="{{ route($route) }}"
                       class="block mx-2 px-3 py-2 rounded-md text-sm {{ request()->routeIs($pattern) ? 'bg-green-900 font-semibold' : 'hover:bg-green-700' }}">
                        {{ $label }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>

    <div class="border-t border-green-700 py-3 space-y-1">
        <a href="{{ route('profile.edit') }}" class="block mx-2 px-3 py-2 rounded-md text-sm hover:bg-green-700">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-[calc(100%-1rem)] text-left mx-2 px-3 py-2 rounded-md text-sm hover:bg-green-700">Log Out</button>
        </form>
    </div>
</nav>
