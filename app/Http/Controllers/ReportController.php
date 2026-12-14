<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Pet;
use App\Models\Report;
use App\Models\ReportType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * List reports. Viewers only see their own reports.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $reports = Report::with(['pet', 'type', 'location', 'user'])
            ->when(! $user->hasRole('Admin', 'Volunteer'), fn ($query) => $query->where('USER_ID', $user->id))
            ->when($request->filled('status'), fn ($query) => $query->where('REP_Status', $request->input('status')))
            ->when($request->filled('type'), fn ($query) => $query->where('TYPE_ID', $request->input('type')))
            ->latest('REP_Date')
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'types' => ReportType::orderBy('TYPE_Name')->get(),
            'statuses' => Report::STATUSES,
        ]);
    }

    /**
     * Show the report submission form.
     */
    public function create(Request $request): View
    {
        return view('reports.create', [...$this->formData(), 'selectedAnimal' => $request->input('animal')]);
    }

    /**
     * Store a submitted report. New reports always start as Pending.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = Location::resolveFormChoice($request->validate($this->rules()));
        $data['USER_ID'] = $request->user()->id;
        $data['REP_Status'] = 'Pending';

        if ($request->hasFile('REP_Photo')) {
            $data['REP_Photo'] = $request->file('REP_Photo')->store('reports', 'public');
        }

        $report = Report::create($data);

        return redirect()->route('reports.show', $report->REP_ID)->with('status', 'Report submitted. It will be validated by a volunteer or admin.');
    }

    /**
     * Display one report.
     */
    public function show(Request $request, string $id): View
    {
        $report = Report::with(['pet', 'type', 'location', 'user'])->findOrFail($id);
        $this->authorizeView($request, $report);

        return view('reports.show', compact('report'));
    }

    /**
     * Show the edit / validation form (Admin and Volunteer).
     */
    public function edit(string $id): View
    {
        $report = Report::findOrFail($id);

        return view('reports.edit', ['report' => $report, ...$this->formData()]);
    }

    /**
     * Update the report, including its validation status.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $report = Report::findOrFail($id);
        $data = Location::resolveFormChoice($request->validate([...$this->rules(), 'REP_Status' => ['required', Rule::in(Report::STATUSES)]]));

        if ($request->hasFile('REP_Photo')) {
            if ($report->REP_Photo) {
                Storage::disk('public')->delete($report->REP_Photo);
            }
            $data['REP_Photo'] = $request->file('REP_Photo')->store('reports', 'public');
        }

        $report->update($data);

        return redirect()->route('reports.show', $report->REP_ID)->with('status', 'Report updated.');
    }

    /**
     * Remove the report (Admin only).
     */
    public function destroy(string $id): RedirectResponse
    {
        $report = Report::findOrFail($id);

        if ($report->REP_Photo) {
            Storage::disk('public')->delete($report->REP_Photo);
        }

        $report->delete();

        return redirect()->route('reports.index')->with('status', 'Report deleted.');
    }

    private function authorizeView(Request $request, Report $report): void
    {
        $user = $request->user();
        abort_unless($user->hasRole('Admin', 'Volunteer') || (int) $report->USER_ID === $user->id, 403);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'TYPE_ID' => ['required', 'exists:report_types,TYPE_ID'],
            'ANI_ID' => ['nullable', 'exists:pets,ANI_ID'],
            'LOC_ID' => ['required', request('LOC_ID') === 'new' ? 'in:new' : 'exists:locations,LOC_ID'],
            'new_location' => ['nullable', 'required_if:LOC_ID,new', 'string', 'max:100'],
            'REP_Date' => ['required', 'date', 'before_or_equal:now'],
            'REP_Details' => ['required', 'string', 'max:5000'],
            'REP_Photo' => ['nullable', 'image', 'max:4096'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'types' => ReportType::orderBy('TYPE_Name')->get(),
            'pets' => Pet::orderBy('ANI_Name')->get(),
            'locations' => Location::orderBy('LOC_Name')->get(),
            'statuses' => Report::STATUSES,
        ];
    }
}
