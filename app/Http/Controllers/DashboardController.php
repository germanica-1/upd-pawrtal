<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Home page with summary cards and recent activity.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'totalAnimals' => Pet::count(),
            'pendingReports' => Report::where('REP_Status', 'Pending')->count(),
            'underTreatment' => Pet::where('ANI_Status', 'Under Treatment')->count(),
            'adopted' => Pet::where('ANI_Status', 'Adopted')->count(),
            'recentReports' => Report::with(['type', 'location'])
                ->when(! $user->hasRole('Admin', 'Volunteer'), fn ($query) => $query->where('USER_ID', $user->id))
                ->latest('REP_Date')->take(5)->get(),
            'recentAnimals' => Pet::with('location')->latest('ANI_RegistrationDate')->take(5)->get(),
        ]);
    }
}
