<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetController extends Controller
{
    /**
     * Animal directory with search and filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $animalId = (int) preg_replace('/\D/', '', $search);

        $pets = Pet::with('location')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search, $animalId) {
                $query->where('ANI_Name', 'like', "%{$search}%")
                    ->orWhere('ANI_Breed', 'like', "%{$search}%")
                    ->orWhere('ANI_Color', 'like', "%{$search}%")
                    ->orWhere('ANI_Markings', 'like', "%{$search}%");

                if ($animalId > 0) {
                    $query->orWhere('ANI_ID', $animalId);
                }
            }))
            ->when($request->filled('species'), fn ($query) => $query->where('ANI_Species', $request->input('species')))
            ->when($request->filled('status'), fn ($query) => $query->where('ANI_Status', $request->input('status')))
            ->when($request->filled('location'), fn ($query) => $query->where('LOC_ID', $request->input('location')))
            ->orderBy('ANI_Name')
            ->paginate(12)
            ->withQueryString();

        return view('animals.index', [
            'pets' => $pets,
            'speciesList' => Pet::distinct()->orderBy('ANI_Species')->pluck('ANI_Species'),
            'locations' => Location::orderBy('LOC_Name')->get(),
            'statuses' => Pet::STATUSES,
        ]);
    }

    /**
     * Show the form for registering a new animal.
     */
    public function create(): View
    {
        return view('animals.create', $this->formData());
    }

    /**
     * Store a newly registered animal.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = Location::resolveFormChoice($request->validate($this->rules()));
        $data['USER_ID'] = $request->user()->id;
        $data['ANI_RegistrationDate'] ??= now()->toDateString();

        if ($request->hasFile('ANI_Photo')) {
            $data['ANI_Photo'] = $request->file('ANI_Photo')->store('pets', 'public');
        }

        $pet = Pet::create($data);

        return redirect()->route('animals.show', $pet->ANI_ID)->with('status', 'Animal registered.');
    }

    /**
     * Display the animal profile.
     */
    public function show(string $id): View
    {
        $pet = Pet::with(['location', 'user', 'latestHealthRecord', 'healthRecords.vetClinic', 'reports.type'])->findOrFail($id);

        return view('animals.show', compact('pet'));
    }

    /**
     * Show the form for editing the animal (including its status).
     */
    public function edit(string $id): View
    {
        $pet = Pet::findOrFail($id);

        return view('animals.edit', ['pet' => $pet, ...$this->formData()]);
    }

    /**
     * Update the animal profile.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $pet = Pet::findOrFail($id);
        $data = Location::resolveFormChoice($request->validate($this->rules()));

        if ($request->hasFile('ANI_Photo')) {
            if ($pet->ANI_Photo) {
                Storage::disk('public')->delete($pet->ANI_Photo);
            }
            $data['ANI_Photo'] = $request->file('ANI_Photo')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('animals.show', $pet->ANI_ID)->with('status', 'Animal updated.');
    }

    /**
     * Remove the animal (its health records are deleted with it).
     */
    public function destroy(string $id): RedirectResponse
    {
        $pet = Pet::findOrFail($id);

        if ($pet->ANI_Photo) {
            Storage::disk('public')->delete($pet->ANI_Photo);
        }

        $pet->delete();

        return redirect()->route('animals.index')->with('status', 'Animal deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'ANI_Name' => ['required', 'string', 'max:45'],
            'ANI_Species' => ['required', 'string', 'max:45'],
            'ANI_Breed' => ['nullable', 'string', 'max:45'],
            'ANI_Sex' => ['nullable', Rule::in(Pet::SEXES)],
            'ANI_BirthYear' => ['nullable', 'integer', 'min:1990', 'max:'.now()->year],
            'ANI_Color' => ['nullable', 'string', 'max:45'],
            'ANI_Markings' => ['nullable', 'string', 'max:100'],
            'ANI_Size' => ['nullable', 'string', 'max:45'],
            'ANI_Personality' => ['nullable', 'string', 'max:100'],
            'ANI_Description' => ['nullable', 'string', 'max:2000'],
            'ANI_Status' => ['required', Rule::in(Pet::STATUSES)],
            'ANI_RegistrationDate' => ['nullable', 'date'],
            'LOC_ID' => ['nullable', request('LOC_ID') === 'new' ? 'in:new' : 'exists:locations,LOC_ID'],
            'new_location' => ['nullable', 'required_if:LOC_ID,new', 'string', 'max:100'],
            'ANI_Photo' => ['nullable', 'image', 'max:4096'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'locations' => Location::orderBy('LOC_Name')->get(),
            'statuses' => Pet::STATUSES,
            'sexes' => Pet::SEXES,
        ];
    }
}
