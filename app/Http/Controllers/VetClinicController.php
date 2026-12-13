<?php

namespace App\Http\Controllers;

use App\Models\VetClinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VetClinicController extends Controller
{
    public function index(): View
    {
        $clinics = VetClinic::orderBy('VET_Name')->get();

        return view('vet-clinics.index', compact('clinics'));
    }

    public function create(): View
    {
        return view('vet-clinics.create');
    }

    public function store(Request $request): RedirectResponse
    {
        VetClinic::create($this->validated($request));

        return redirect()->route('vet-clinics.index')->with('status', 'Clinic added.');
    }

    public function show(string $id): View
    {
        $clinic = VetClinic::findOrFail($id);

        return view('vet-clinics.show', compact('clinic'));
    }

    public function edit(string $id): View
    {
        $clinic = VetClinic::findOrFail($id);

        return view('vet-clinics.edit', compact('clinic'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        VetClinic::findOrFail($id)->update($this->validated($request));

        return redirect()->route('vet-clinics.index')->with('status', 'Clinic updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        VetClinic::findOrFail($id)->delete();

        return redirect()->route('vet-clinics.index')->with('status', 'Clinic deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'VET_Name' => ['required', 'string', 'max:100'],
            'VET_Address' => ['nullable', 'string', 'max:2000'],
            'VET_ContactNumber' => ['nullable', 'string', 'max:45'],
            'VET_Email' => ['nullable', 'email', 'max:45'],
            'VET_OperatingHours' => ['nullable', 'string', 'max:100'],
            'VET_DoctorName' => ['nullable', 'string', 'max:100'],
        ]);
        $data['VET_EmergencyService'] = $request->boolean('VET_EmergencyService');

        return $data;
    }
}
