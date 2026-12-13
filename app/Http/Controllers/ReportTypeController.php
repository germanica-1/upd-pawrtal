<?php

namespace App\Http\Controllers;

use App\Models\ReportType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportTypeController extends Controller
{
    public function index(): View
    {
        $types = ReportType::withCount('reports')->orderBy('TYPE_Name')->get();

        return view('report-types.index', compact('types'));
    }

    public function create(): View
    {
        return view('report-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        ReportType::create($request->validate($this->rules()));

        return redirect()->route('report-types.index')->with('status', 'Report type added.');
    }

    public function show(string $id): View
    {
        $type = ReportType::withCount('reports')->findOrFail($id);

        return view('report-types.show', compact('type'));
    }

    public function edit(string $id): View
    {
        $type = ReportType::findOrFail($id);

        return view('report-types.edit', compact('type'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        ReportType::findOrFail($id)->update($request->validate($this->rules()));

        return redirect()->route('report-types.index')->with('status', 'Report type updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $type = ReportType::withCount('reports')->findOrFail($id);

        if ($type->reports_count > 0) {
            return back()->with('error', 'This report type is used by existing reports and cannot be deleted.');
        }

        $type->delete();

        return redirect()->route('report-types.index')->with('status', 'Report type deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'TYPE_Name' => ['required', 'string', 'max:45'],
            'TYPE_Description' => ['nullable', 'string', 'max:200'],
        ];
    }
}
