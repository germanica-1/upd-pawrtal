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
     * Seed the application's database with the team's campus animal records.
     * Animal and health record IDs are kept as recorded, so animal codes (ANI-0001, ...) stay the same.
     */
    public function run(): void
    {
        $roles = collect([
            'Admin' => 'Full system access: manages users, animal profiles, records and system data.',
            'Volunteer' => 'Authorized organization representative: manages animal information, health records and validates reports.',
            'Viewer' => 'Students, staff, faculty and visitors: view basic animal information and submit reports.',
        ])->map(fn ($description, $name) => Role::create(['role_name' => $name, 'role_description' => $description]));

        // Every account's password is "password" (set by UserFactory). Created in this order, so the IDs are 1 to 5.
        User::factory()->create(['name' => 'Miraz De Castro', 'email' => 'admin@up.edu.ph', 'role_id' => $roles['Admin']->id]);
        User::factory()->create(['name' => 'Maria Santos', 'email' => 'volunteer@up.edu.ph', 'role_id' => $roles['Volunteer']->id]);
        User::factory()->create(['name' => 'Carlo Reyes', 'email' => 'carlo@up.edu.ph', 'role_id' => $roles['Volunteer']->id]);
        User::factory()->create(['name' => 'Angela Cruz', 'email' => 'viewer@up.edu.ph', 'role_id' => $roles['Viewer']->id]);
        User::factory()->unverified()->create(['name' => 'Miraz', 'email' => 'mrdecastro@up.edu.ph', 'role_id' => $roles['Viewer']->id]);

        // Created in this order, so LOC_ID is 1 to 9.
        collect([
            'Palma Hall' => 'College of Social Sciences and Philosophy building.',
            'AS Steps' => 'Front steps of Palma Hall facing the Academic Oval.',
            'Sunken Garden' => 'Large open field beside the University Library.',
            'Area 2' => 'Residential and food stall area near Kalayaan.',
            'Vinzons Hall' => 'Student union building.',
            'Lagoon' => 'University lagoon area behind Palma Hall.',
            'Quezon Hall' => 'Administration building.',
            'Lagmay Hall' => 'Department of Psychology',
            'University Archives' => 'Temporarily located at the Old Chemical Engineering Laboratory on Magsaysay Avenue',
        ])->each(fn ($description, $name) => Location::create(['LOC_Name' => $name, 'LOC_Description' => $description]));

        // Created in this order, so TYPE_ID is 1 to 7.
        collect([
            'Sighting' => 'Animal was seen at a location.',
            'Feeding' => 'Animal was fed.',
            'Health Observation' => 'General observation about the animal\'s health.',
            'Injury' => 'Animal appears injured.',
            'Illness' => 'Animal appears sick.',
            'Lost' => 'Animal is missing or lost.',
            'Found' => 'A lost animal has been found.',
        ])->each(fn ($description, $name) => ReportType::create(['TYPE_Name' => $name, 'TYPE_Description' => $description]));

        VetClinic::create(['VET_Name' => 'UP Veterinary Teaching Hospital', 'VET_Address' => 'Magsaysay Ave, UP Diliman, Quezon City', 'VET_ContactNumber' => '(02) 8981-8500', 'VET_Email' => 'uplbvth@up.edu.ph', 'VET_OperatingHours' => 'Mon-Fri 8AM-5PM', 'VET_EmergencyService' => false, 'VET_DoctorName' => 'Dr. Ana Villanueva']);
        VetClinic::create(['VET_Name' => 'Katipunan Animal Clinic', 'VET_Address' => 'Katipunan Ave, Quezon City', 'VET_ContactNumber' => '0917 555 0123', 'VET_Email' => 'katipunanvet@example.com', 'VET_OperatingHours' => 'Daily 24 hours', 'VET_EmergencyService' => true, 'VET_DoctorName' => 'Dr. Paolo Garcia']);

        // Fresh seed = fresh database, so old uploaded photos are orphans; replace them with the animals' photos.
        $disk = Storage::disk('public');
        $disk->deleteDirectory('pets');
        $disk->deleteDirectory('reports');

        // [ANI_ID, registered by USER_ID, LOC_ID, name, species, breed, sex, birth year, color, markings, size, personality, description, status, registration date]
        $animals = [
            [1, 2, 8, 'Banlag', 'Cat', 'Puspin', 'Female', 2025, 'light brown and grayish-tan', 'bottom left fang is out', 'Small', 'Laid-back', 'Dark brown and black tabby markings', 'Healthy', '2026-01-13'],
            [2, 2, 5, 'Brownie', 'Dog', 'Aspin', 'Male', 2019, 'Reddish-brown / tan', null, 'Medium', 'Friendly', 'short-haired dog with a reddish-brown and tan coat', 'Healthy', '2026-02-13'],
            [3, 2, 9, 'Pol', 'Cat', 'Puspin', 'Female', 2022, 'Black and white', null, 'Small', 'Friendly', 'Black and white puspin', 'Healthy', '2026-12-08'],
            [5, 2, 1, 'Chichay', 'Cat', 'Puspin', 'Female', 2025, 'predominantly white', 'orange markings on the head', 'Small', 'Friendly', 'predominantly white cat with orange markings on the head', 'Missing', '2026-04-13'],
            [6, 2, 7, 'Bantay', 'Dog', 'Aspin', 'Male', 2018, 'light brown', 'none', 'Medium', 'Friendly', 'Aspin with lean build and solid light brown coat', 'Healthy', '2026-05-13'],
            [7, 2, 6, 'Mingming', 'Cat', 'Puspin', 'Female', 2022, 'Orange and white', 'grayish-brown patches', 'Small', 'Friendly', 'predominantly white Puspin with orange and grayish-brown patches', 'Healthy', '2026-06-13'],
            [8, 2, 3, 'Choco', 'Dog', 'Aspin', 'Female', 2021, 'White', 'Tan markings', 'Medium', 'Friendly', 'Tan Aspin with dark muzzle', 'Healthy', '2026-07-13'],
            [10, 2, 9, 'Persia', 'Cat', 'Puspin', 'Female', 2023, 'White and gray-brown', null, 'Small', 'Masungit, nananapak HAHAHA', 'predominantly white coat and gray-brown tabby markings', 'Healthy', '2026-09-13'],
            [12, 2, 6, 'Bruno', 'Dog', 'Aspin', 'Male', 2022, 'Brindle', 'Black stripes on tan coat', 'Medium', 'Friendly', 'Brindle Aspin with black stripes on tan coat.', 'Healthy', '2026-11-13'],
            [13, 2, 8, 'Albert', 'Cat', 'Puspin', 'Female', 2024, 'grayish-brown', 'dark stripes', 'Small', 'Friendly', 'grayish-brown coat featuring dark brown and black mackerel tabby stripes', 'Adopted', '2026-12-13'],
            [14, 1, 8, 'Ilap', 'Cat', 'Puspin', 'Male', 2024, 'dark brown', 'lighter brown markings around the face', 'Small', 'shy', 'predominantly dark brown and black coat featuring subtle tabby stripes', 'Under Treatment', '2026-12-14'],
        ];

        foreach ($animals as [$id, $userId, $locationId, $name, $species, $breed, $sex, $birthYear, $color, $markings, $size, $personality, $description, $status, $registeredOn]) {
            $photo = strtolower($name).'.jpg';

            Pet::forceCreate([
                'ANI_ID' => $id,
                'USER_ID' => $userId,
                'LOC_ID' => $locationId,
                'ANI_Name' => $name,
                'ANI_Species' => $species,
                'ANI_Breed' => $breed,
                'ANI_Sex' => $sex,
                'ANI_BirthYear' => $birthYear,
                'ANI_Color' => $color,
                'ANI_Markings' => $markings,
                'ANI_Size' => $size,
                'ANI_Personality' => $personality,
                'ANI_Description' => $description,
                'ANI_Status' => $status,
                'ANI_RegistrationDate' => $registeredOn,
                'ANI_Photo' => $disk->putFileAs('pets', new File(database_path('seeders/photos/'.$photo)), $photo),
            ]);
        }

        // [HLT_ID, ANI_ID, VET_ID, recorded by USER_ID, vaccination status, vaccine type, vaccination date, sterilized, treatment details, health status, date recorded]
        $healthRecords = [
            [1, 1, 1, 2, 'Vaccinated', 'Anti-Rabies', '2026-06-13', true, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [2, 2, 2, 2, 'Vaccinated', '5-in-1 Vaccine', '2026-06-13', true, 'Wound treatment and antibiotics.', 'Healthy', '2026-11-13'],
            [3, 3, 1, 2, 'Vaccinated', 'Anti-Rabies', '2026-06-13', false, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [5, 5, 1, 2, 'Vaccinated', 'Anti-Rabies', '2026-06-13', true, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [6, 6, 2, 2, 'Vaccinated', '5-in-1 Vaccine', '2026-06-13', false, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [7, 7, 1, 2, 'Vaccinated', 'Anti-Rabies', '2026-06-13', true, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [8, 8, 2, 2, 'Not Vaccinated', null, null, true, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [10, 10, 2, 2, 'Vaccinated', '5-in-1 Vaccine', '2026-06-13', true, 'Wound treatment and antibiotics.', 'Healthy', '2026-11-13'],
            [12, 12, 2, 2, 'Not Vaccinated', null, null, false, 'Routine check-up.', 'Healthy', '2026-11-13'],
            [13, 13, 1, 2, 'Vaccinated', 'Anti-Rabies', '2026-06-13', true, 'Routine check-up.', 'Healthy', '2026-11-13'],
        ];

        foreach ($healthRecords as [$id, $animalId, $clinicId, $userId, $vaccinationStatus, $vaccineType, $vaccinatedOn, $sterilized, $treatment, $healthStatus, $recordedOn]) {
            HealthRecord::forceCreate([
                'HLT_ID' => $id,
                'ANI_ID' => $animalId,
                'VET_ID' => $clinicId,
                'USER_ID' => $userId,
                'HLT_VaccinationStatus' => $vaccinationStatus,
                'HLT_VaccineType' => $vaccineType,
                'HLT_VaccinationDate' => $vaccinatedOn,
                'HLT_SterilizationStatus' => $sterilized,
                'HLT_TreatmentDetails' => $treatment,
                'HLT_HealthStatus' => $healthStatus,
                'HLT_DateRecorded' => $recordedOn,
            ]);
        }

        // [ANI_ID (null = unknown animal), submitted by USER_ID, TYPE_ID, LOC_ID, date and time, details, status]
        $reports = [
            [1, 2, 1, 1, '2026-12-13 22:30', 'Resting near the library.', 'Validated'],
            [2, 2, 4, 2, '2026-12-12 22:30', 'Brownie is limping on the front left leg.', 'Pending'],
            [3, 3, 1, 3, '2026-11-11 22:30', 'Pusa seen eating near Palma Hall.', 'Validated'],
            [null, 4, 7, 4, '2026-10-10 22:30', 'Possibly Tisoy seen outside campus.', 'Rejected'],
            [5, 3, 6, 5, '2026-11-09 22:30', 'Chichay not seen for 3 days.', 'Validated'],
            [6, 4, 2, 7, '2026-09-08 22:30', 'Fed Bantay with dry food.', 'Validated'],
            [10, 4, 5, 1, '2026-12-04 22:30', 'Snow is sneezing a lot.', 'Pending'],
            [7, 2, 3, 6, '2026-08-07 22:30', 'Mingming looks healthy and active.', 'Validated'],
            [null, 1, 1, 2, '2026-07-03 22:30', 'Tiger spotted at AS Steps.', 'Validated'],
            [null, 5, 4, 1, '2026-12-14 16:56', 'May black dog po sa may kalsada sa may sunken garden na mukhang nasagasaan. nasa gilid lang po siya ng kalsada and mahinang umiiyak', 'Pending'],
        ];

        foreach ($reports as [$animalId, $userId, $typeId, $locationId, $reportedAt, $details, $status]) {
            Report::create([
                'ANI_ID' => $animalId,
                'USER_ID' => $userId,
                'TYPE_ID' => $typeId,
                'LOC_ID' => $locationId,
                'REP_Date' => $reportedAt,
                'REP_Details' => $details,
                'REP_Status' => $status,
            ]);
        }
    }
}
