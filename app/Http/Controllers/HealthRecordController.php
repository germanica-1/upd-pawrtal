<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\VetClinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HealthRecordController extends Controller
{
    public function index(): View
    {
        $records = HealthRecord::with(['pet', 'vetClinic'])->latest('HLT_DateRecorded')->paginate(15);

        return view('health-records.index', compact('records'));
    }

    public function create(Request $request): View
    {
        return view('health-records.create', [...$this->formData(), 'selectedAnimal' => $request->input('animal')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['USER_ID'] = $request->user()->id;
        $data['HLT_SterilizationStatus'] = $request->boolean('HLT_SterilizationStatus');

        $record = HealthRecord::create($data);

        return redirect()->route('animals.show', $record->ANI_ID)->with('status', 'Health record added.');
    }

    public function show(string $id): View
    {
        $record = HealthRecord::with(['pet', 'vetClinic', 'user'])->findOrFail($id);

        return view('health-records.show', compact('record'));
    }

    public function edit(string $id): View
    {
        $record = HealthRecord::findOrFail($id);

        return view('health-records.edit', ['record' => $record, ...$this->formData()]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $record = HealthRecord::findOrFail($id);
        $data = $request->validate($this->rules());
        $data['HLT_SterilizationStatus'] = $request->boolean('HLT_SterilizationStatus');

        $record->update($data);

        return redirect()->route('health-records.show', $record->HLT_ID)->with('status', 'Health record updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        HealthRecord::findOrFail($id)->delete();

        return redirect()->route('health-records.index')->with('status', 'Health record deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'ANI_ID' => ['required', 'exists:pets,ANI_ID'],
            'VET_ID' => ['nullable', 'exists:vet_clinics,VET_ID'],
            'HLT_VaccinationStatus' => ['required', 'in:Vaccinated,Not Vaccinated'],
            'HLT_VaccineType' => ['nullable', 'string', 'max:100'],
            'HLT_VaccinationDate' => ['nullable', 'date'],
            'HLT_TreatmentDetails' => ['nullable', 'string', 'max:5000'],
            'HLT_HealthStatus' => ['required', 'in:Healthy,Sick'],
            'HLT_DateRecorded' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'pets' => Pet::orderBy('ANI_Name')->get(),
            'clinics' => VetClinic::orderBy('VET_Name')->get(),
        ];
    }
}
