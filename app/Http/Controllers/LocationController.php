<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::withCount('pets')->orderBy('LOC_Name')->get();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Location::create($request->validate($this->rules()));

        return redirect()->route('locations.index')->with('status', 'Location added.');
    }

    public function show(string $id): View
    {
        $location = Location::with('pets')->findOrFail($id);

        return view('locations.show', compact('location'));
    }

    public function edit(string $id): View
    {
        $location = Location::findOrFail($id);

        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        Location::findOrFail($id)->update($request->validate($this->rules()));

        return redirect()->route('locations.index')->with('status', 'Location updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        Location::findOrFail($id)->delete();

        return redirect()->route('locations.index')->with('status', 'Location deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'LOC_Name' => ['required', 'string', 'max:100'],
            'LOC_Description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
