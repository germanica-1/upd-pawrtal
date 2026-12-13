<?php

namespace Database\Seeders;

use App\Models\HealthRecord;
use App\Models\Location;
use App\Models\Pet;
use App\Models\Report;
use App\Models\ReportType;
use App\Models\Role;
use App\Models\User;
use App\Models\VetClinic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with demo data (sample data from the project proposal).
     */
    public function run(): void
    {
        $roles = collect([
            'Admin' => 'Full system access: manages users, animal profiles, records and system data.',
            'Volunteer' => 'Authorized organization representative: manages animal information, health records and validates reports.',
            'Viewer' => 'Students, staff, faculty and visitors: view basic animal information and submit reports.',
        ])->map(fn ($description, $name) => Role::create(['role_name' => $name, 'role_description' => $description]));

        $admin = User::factory()->create(['name' => 'Juan Dela Cruz', 'email' => 'admin@up.edu.ph', 'role_id' => $roles['Admin']->id]);
        $volunteer = User::factory()->create(['name' => 'Maria Santos', 'email' => 'volunteer@up.edu.ph', 'role_id' => $roles['Volunteer']->id]);
        $volunteer2 = User::factory()->create(['name' => 'Carlo Reyes', 'email' => 'carlo@up.edu.ph', 'role_id' => $roles['Volunteer']->id]);
        $viewer = User::factory()->create(['name' => 'Angela Cruz', 'email' => 'viewer@up.edu.ph', 'role_id' => $roles['Viewer']->id]);

        $locations = collect([
            'Palma Hall' => 'College of Social Sciences and Philosophy building.',
            'AS Steps' => 'Front steps of Palma Hall facing the Academic Oval.',
            'Sunken Garden' => 'Large open field beside the University Library.',
            'Area 2' => 'Residential and food stall area near Kalayaan.',
            'Vinzons Hall' => 'Student union building.',
            'Lagoon' => 'University lagoon area behind Palma Hall.',
            'Quezon Hall' => 'Administration building.',
        ])->map(fn ($description, $name) => Location::create(['LOC_Name' => $name, 'LOC_Description' => $description]));

        $types = collect([
            'Sighting' => 'Animal was seen at a location.',
            'Feeding' => 'Animal was fed.',
            'Health Observation' => 'General observation about the animal\'s health.',
            'Injury' => 'Animal appears injured.',
            'Illness' => 'Animal appears sick.',
            'Lost' => 'Animal is missing or lost.',
            'Found' => 'A lost animal has been found.',
        ])->map(fn ($description, $name) => ReportType::create(['TYPE_Name' => $name, 'TYPE_Description' => $description]));

        $clinics = collect([
            VetClinic::create(['VET_Name' => 'UP Veterinary Teaching Hospital', 'VET_Address' => 'Magsaysay Ave, UP Diliman, Quezon City', 'VET_ContactNumber' => '(02) 8981-8500', 'VET_Email' => 'uplbvth@up.edu.ph', 'VET_OperatingHours' => 'Mon-Fri 8AM-5PM', 'VET_EmergencyService' => false, 'VET_DoctorName' => 'Dr. Ana Villanueva']),
            VetClinic::create(['VET_Name' => 'Katipunan Animal Clinic', 'VET_Address' => 'Katipunan Ave, Quezon City', 'VET_ContactNumber' => '0917 555 0123', 'VET_Email' => 'katipunanvet@example.com', 'VET_OperatingHours' => 'Daily 24 hours', 'VET_EmergencyService' => true, 'VET_DoctorName' => 'Dr. Paolo Garcia']),
        ]);

        // [name, species, breed, sex, birth year, color, markings, status, location, months ago registered]
        $animals = [
            ['Ming', 'Cat', 'Puspin', 'Male', 2021, 'Orange and white', 'White paws and chest', 'Healthy', 'Palma Hall', 11],
            ['Brownie', 'Dog', 'Aspin', 'Female', 2019, 'Dark brindle', 'Thin coat, skin condition on back', 'Under Treatment', 'AS Steps', 10],
            ['Pusa', 'Cat', 'Puspin', 'Female', 2022, 'Calico', 'Orange patch on left eye', 'Healthy', 'Sunken Garden', 9],
            ['Tisoy', 'Dog', 'Aspin', 'Male', 2020, 'White and brown', 'Brown ears and back patch', 'Adopted', 'Area 2', 9],
            ['Chichay', 'Cat', 'Puspin', 'Female', 2025, 'Gray tabby', 'Striped tail', 'Missing', 'Vinzons Hall', 8],
            ['Bantay', 'Dog', 'Aspin', 'Male', 2018, 'White with brown spots', 'Brown patches on body', 'Healthy', 'Quezon Hall', 7],
            ['Mingming', 'Cat', 'Puspin', 'Female', 2022, 'White and gray', 'Gray patches on back', 'Healthy', 'Lagoon', 6],
            ['Choco', 'Dog', 'Aspin', 'Female', 2021, 'Tan', 'Dark muzzle', 'Adopted', 'Sunken Garden', 5],
            ['Kulot', 'Dog', 'Aspin', 'Male', 2020, 'White and brown', 'Brown head patch', 'Healthy', 'Area 2', 4],
            ['Snow', 'Cat', 'Puspin', 'Female', 2023, 'White and black', 'Black patches on head and back', 'Under Treatment', 'Palma Hall', 3],
            ['Tiger', 'Cat', 'Puspin', 'Male', 2025, 'Brown tabby', 'Striped legs', 'Healthy', 'AS Steps', 2],
            ['Bruno', 'Dog', 'Aspin', 'Male', 2022, 'Brindle', 'Black stripes on tan coat', 'Healthy', 'Lagoon', 1],
            ['Luna', 'Cat', 'Puspin', 'Female', 2024, 'Calico', 'Orange and black patches', 'Adopted', 'Vinzons Hall', 0],
        ];

        // Fresh seed = fresh database, so old uploaded photos are orphans; replace them with the demo photos.
        $disk = Storage::disk('public');
        $disk->deleteDirectory('pets');
        $disk->deleteDirectory('reports');

        $pets = collect($animals)->map(fn ($a) => Pet::create([
            'USER_ID' => $volunteer->id,
            'LOC_ID' => $locations[$a[8]]->LOC_ID,
            'ANI_Name' => $a[0],
            'ANI_Species' => $a[1],
            'ANI_Breed' => $a[2],
            'ANI_Sex' => $a[3],
            'ANI_BirthYear' => $a[4],
            'ANI_Color' => $a[5],
            'ANI_Markings' => $a[6],
            'ANI_Size' => $a[1] === 'Dog' ? 'Medium' : 'Small',
            'ANI_Personality' => 'Friendly',
            'ANI_Description' => "{$a[5]} {$a[2]} with ".lcfirst($a[6]).'.',
            'ANI_Status' => $a[7],
            'ANI_RegistrationDate' => now()->subMonths($a[9])->toDateString(),
            'ANI_Photo' => $disk->putFileAs('pets', new File(database_path('seeders/photos/'.strtolower($a[0]).'.jpg')), strtolower($a[0]).'.jpg'),
        ]));

        $pets->each(function (Pet $pet, int $index) use ($clinics, $volunteer) {
            HealthRecord::create([
                'ANI_ID' => $pet->ANI_ID,
                'VET_ID' => $clinics[$index % 2]->VET_ID,
                'USER_ID' => $volunteer->id,
                'HLT_VaccinationStatus' => $index % 4 === 3 ? 'Not Vaccinated' : 'Vaccinated',
                'HLT_VaccineType' => $index % 4 === 3 ? null : ($index % 2 ? '5-in-1 Vaccine' : 'Anti-Rabies'),
                'HLT_VaccinationDate' => $index % 4 === 3 ? null : now()->subMonths(6)->toDateString(),
                'HLT_SterilizationStatus' => $index % 3 !== 2,
                'HLT_TreatmentDetails' => $pet->ANI_Status === 'Under Treatment' ? 'Wound treatment and antibiotics.' : 'Routine check-up.',
                'HLT_HealthStatus' => $pet->ANI_Status === 'Under Treatment' ? 'Sick' : 'Healthy',
                'HLT_DateRecorded' => now()->subMonths(1)->toDateString(),
            ]);
        });

        // [animal index, user, type, status, months ago, details]
        $reports = [
            [0, $volunteer, 'Sighting', 'Validated', 0, 'Ming resting near the library.'],
            [1, $volunteer, 'Injury', 'Pending', 0, 'Brownie is limping on the front left leg.'],
            [2, $volunteer2, 'Sighting', 'Validated', 1, 'Pusa seen eating near Palma Hall.'],
            [3, $viewer, 'Found', 'Rejected', 2, 'Possibly Tisoy seen outside campus.'],
            [4, $volunteer2, 'Lost', 'Pending', 1, 'Chichay not seen for 3 days.'],
            [5, $viewer, 'Feeding', 'Validated', 3, 'Fed Bantay with dry food.'],
            [9, $viewer, 'Illness', 'Pending', 0, 'Snow is sneezing a lot.'],
            [6, $volunteer, 'Health Observation', 'Validated', 4, 'Mingming looks healthy and active.'],
            [10, $admin, 'Sighting', 'Validated', 5, 'Tiger spotted at AS Steps.'],
        ];

        foreach ($reports as [$petIndex, $user, $type, $status, $monthsAgo, $details]) {
            $pet = $pets[$petIndex];
            Report::create([
                'ANI_ID' => $pet->ANI_ID,
                'USER_ID' => $user->id,
                'TYPE_ID' => $types[$type]->TYPE_ID,
                'LOC_ID' => $pet->LOC_ID,
                'REP_Date' => now()->subMonths($monthsAgo)->subDays($petIndex),
                'REP_Details' => $details,
                'REP_Status' => $status,
            ]);
        }
    }
}
