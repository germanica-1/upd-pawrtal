<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Pet;
use App\Models\Report;
use App\Models\ReportType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Custom project feature: Reports & Analytics page with CSV export.
 */
class AnalyticsController extends Controller
{
    /**
     * Show the analytics page.
     */
    public function index(): View
    {
        return view('analytics.index', ['stats' => $this->stats()]);
    }

    /**
     * Download every statistic on the analytics page as one CSV file.
     */
    public function export(): StreamedResponse
    {
        $stats = $this->stats();

        return response()->streamDownload(function () use ($stats) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Section', 'Label', 'Count']);
            fputcsv($out, ['Summary', 'Total registered animals', $stats['total']]);
            fputcsv($out, ['Summary', 'Adopted animals', $stats['adopted']]);
            fputcsv($out, ['Summary', 'Adoption rate (%)', $stats['adoptionRate']]);
            fputcsv($out, ['Summary', 'Total incident reports', $stats['totalReports']]);

            foreach ($stats['sections'] as $section => $rows) {
                foreach ($rows as $label => $count) {
                    fputcsv($out, [$section, $label, $count]);
                }
            }

            fclose($out);
        }, 'paw-rtal-analytics-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Compute all statistics used by the page and the export.
     *
     * @return array{total: int, adopted: int, adoptionRate: float, totalReports: int, sections: array<string, Collection<string, int>>}
     */
    private function stats(): array
    {
        $pets = Pet::with('latestHealthRecord')->get();
        $total = $pets->count();
        $adopted = $pets->where('ANI_Status', 'Adopted')->count();
        $reportDates = Report::pluck('REP_Date')->map(fn ($date) => Carbon::parse($date));

        $lastTwelveMonths = collect(range(11, 0))->map(fn ($monthsAgo) => now()->startOfMonth()->subMonths($monthsAgo)->format('Y-m'));

        $registrationsPerMonth = $pets->countBy(fn ($pet) => $pet->ANI_RegistrationDate?->format('Y-m'));
        $runningTotal = $pets->filter(fn ($pet) => $pet->ANI_RegistrationDate?->format('Y-m') < $lastTwelveMonths->first())->count();
        $populationTrend = $lastTwelveMonths->mapWithKeys(function ($month) use ($registrationsPerMonth, &$runningTotal) {
            $runningTotal += $registrationsPerMonth->get($month, 0);

            return [$month => $runningTotal];
        });

        $reportsPerMonth = $reportDates->countBy(fn ($date) => $date->format('Y-m'));

        return [
            'total' => $total,
            'adopted' => $adopted,
            'adoptionRate' => $total > 0 ? round($adopted / $total * 100, 1) : 0.0,
            'totalReports' => $reportDates->count(),
            'sections' => [
                'Population by species' => $pets->countBy('ANI_Species')->sortDesc(),
                'Population by location' => Location::withCount('pets')->orderByDesc('pets_count')->pluck('pets_count', 'LOC_Name'),
                'Population by status' => collect(Pet::STATUSES)->mapWithKeys(fn ($status) => [$status => $pets->where('ANI_Status', $status)->count()]),
                'Vaccination status' => $pets->countBy(fn ($pet) => $pet->latestHealthRecord?->HLT_VaccinationStatus ?? 'No record'),
                'Sterilization status' => $pets->countBy(fn ($pet) => match ($pet->latestHealthRecord?->HLT_SterilizationStatus) {
                    true => 'Sterilized',
                    false => 'Not sterilized',
                    null => 'No record',
                }),
                'Reports by category' => ReportType::withCount('reports')->orderByDesc('reports_count')->pluck('reports_count', 'TYPE_Name'),
                'Reports by status' => collect(Report::STATUSES)->mapWithKeys(fn ($status) => [$status => Report::where('REP_Status', $status)->count()]),
                'Reports per month' => $lastTwelveMonths->mapWithKeys(fn ($month) => [$month => $reportsPerMonth->get($month, 0)]),
                'New animals per month' => $lastTwelveMonths->mapWithKeys(fn ($month) => [$month => $registrationsPerMonth->get($month, 0)]),
                'Total population trend' => $populationTrend,
            ],
        ];
    }
}
