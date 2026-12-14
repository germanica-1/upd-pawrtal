<?php

use App\Models\Location;
use App\Models\Pet;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed();
    $this->admin = User::where('email', 'admin@up.edu.ph')->first();
    $this->volunteer = User::where('email', 'volunteer@up.edu.ph')->first();
    $this->viewer = User::where('email', 'viewer@up.edu.ph')->first();
});

it('lets every role see the dashboard and animal directory', function (string $email) {
    $user = User::where('email', $email)->first();

    $this->actingAs($user)->get('/dashboard')->assertOk();
    $this->actingAs($user)->get('/animals')->assertOk()->assertSee('Banlag');
    $this->actingAs($user)->get('/animals/'.Pet::first()->ANI_ID)->assertOk();
})->with(['admin@up.edu.ph', 'volunteer@up.edu.ph', 'viewer@up.edu.ph']);

it('blocks viewers from managing animals, analytics and admin pages', function () {
    $this->actingAs($this->viewer)->get('/animals/create')->assertForbidden();
    $this->actingAs($this->viewer)->get('/analytics')->assertForbidden();
    $this->actingAs($this->viewer)->get('/users')->assertForbidden();
    $this->actingAs($this->viewer)->delete('/animals/'.Pet::first()->ANI_ID)->assertForbidden();
});

it('lets volunteers manage animals but not users or deletes', function () {
    $this->actingAs($this->volunteer)->get('/animals/create')->assertOk();
    $this->actingAs($this->volunteer)->get('/users')->assertForbidden();
    $this->actingAs($this->volunteer)->delete('/animals/'.Pet::first()->ANI_ID)->assertForbidden();
});

it('lets admins open every resource index', function (string $uri) {
    $this->actingAs($this->admin)->get($uri)->assertOk();
})->with(['/users', '/roles', '/locations', '/report-types', '/vet-clinics', '/health-records', '/reports', '/analytics']);

it('finds an animal by its ID and computes its age', function () {
    $pet = Pet::where('ANI_Name', 'Persia')->first();

    $this->actingAs($this->viewer)->get('/animals?search=ANI-0010')->assertSee('Persia');
    expect($pet->ANI_ID)->toBe(10)
        ->and($pet->age)->toBe(now()->year - 2023);
    Storage::disk('public')->assertExists($pet->ANI_Photo);
});

it('creates viewer reports as pending and hides other users reports', function () {
    $this->actingAs($this->viewer)->post('/reports', [
        'TYPE_ID' => 1,
        'LOC_ID' => 1,
        'REP_Date' => now()->subHour()->format('Y-m-d\TH:i'),
        'REP_Details' => 'Cat sleeping by the stairs.',
    ])->assertRedirect();

    $report = Report::latest('REP_ID')->first();
    expect($report->REP_Status)->toBe('Pending')
        ->and($report->USER_ID)->toBe($this->viewer->id);

    $someoneElses = Report::where('USER_ID', '!=', $this->viewer->id)->first();
    $this->actingAs($this->viewer)->get('/reports/'.$someoneElses->REP_ID)->assertForbidden();
    $this->actingAs($this->viewer)->get('/reports/'.$report->REP_ID.'/edit')->assertForbidden();
});

it('lets volunteers validate a report', function () {
    $report = Report::where('REP_Status', 'Pending')->first();

    $this->actingAs($this->volunteer)->put('/reports/'.$report->REP_ID, [
        'TYPE_ID' => $report->TYPE_ID,
        'LOC_ID' => $report->LOC_ID,
        'ANI_ID' => $report->ANI_ID,
        'REP_Date' => $report->REP_Date->format('Y-m-d\TH:i'),
        'REP_Details' => $report->REP_Details,
        'REP_Status' => 'Validated',
    ])->assertRedirect();

    expect($report->fresh()->REP_Status)->toBe('Validated');
});

it('adds a new location from the report form', function () {
    $this->actingAs($this->viewer)->post('/reports', [
        'TYPE_ID' => 1,
        'LOC_ID' => 'new',
        'new_location' => 'Main Library steps',
        'REP_Date' => now()->subHour()->format('Y-m-d\TH:i'),
        'REP_Details' => 'Dog resting by the entrance.',
    ])->assertRedirect();

    $location = Location::where('LOC_Name', 'Main Library steps')->sole();
    expect(Report::latest('REP_ID')->first()->LOC_ID)->toBe($location->LOC_ID);
});

it('reuses an existing location when the new name matches', function () {
    $existing = Location::first();
    $count = Location::count();

    $this->actingAs($this->volunteer)->post('/animals', [
        'ANI_Name' => 'Bantay Jr',
        'ANI_Species' => 'Dog',
        'ANI_Status' => 'Healthy',
        'LOC_ID' => 'new',
        'new_location' => '  '.strtoupper($existing->LOC_Name).' ',
    ])->assertRedirect();

    expect(Location::count())->toBe($count)
        ->and(Pet::where('ANI_Name', 'Bantay Jr')->sole()->LOC_ID)->toBe($existing->LOC_ID);
});

it('requires a name when adding a new location', function () {
    $count = Location::count();

    $this->actingAs($this->viewer)->post('/reports', [
        'TYPE_ID' => 1,
        'LOC_ID' => 'new',
        'REP_Date' => now()->subHour()->format('Y-m-d\TH:i'),
        'REP_Details' => 'Cat by the gate.',
    ])->assertSessionHasErrors('new_location');

    expect(Location::count())->toBe($count);
});

it('exports analytics as CSV', function () {
    $response = $this->actingAs($this->admin)->get('/analytics/export');

    $response->assertOk()->assertHeader('Content-Type', 'text/csv; charset=utf-8');
    expect($response->streamedContent())
        ->toContain('"Total registered animals",11')
        ->toContain('"Population by species",Cat,7');
});
