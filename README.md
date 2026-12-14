# UP Diliman Paw-rtal: Campus Animal Tracking and Monitoring System

**UP Diliman Paw-rtal** is a web-based system for monitoring the community cats and dogs of the University of the Philippines Diliman campus. Volunteers and organization representatives use it to keep animal profiles, health and vaccination records, and campus locations in one place. Students, staff and visitors can browse the animal directory and report sightings, injuries, and lost or found animals.

The project was built with **Laravel 13**, **Laravel Breeze**, **Tailwind CSS** and **Alpine.js** as the term project for **LIS 161 (Information and Communications Technology in LIS II)** at the UP School of Library and Information Studies.

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Roles and Permissions](#roles-and-permissions)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation with Laravel Herd](#installation-with-laravel-herd)
- [Installation without Herd (Linux)](#installation-without-herd-linux)
- [Configuration](#configuration)
- [Demo Accounts](#demo-accounts)
- [Walkthrough](#walkthrough)
- [Code Submission Guide](#code-submission-guide)
- [Database Schema](#database-schema)
- [Running the Tests](#running-the-tests)
- [Troubleshooting](#troubleshooting)
- [Known Limitations](#known-limitations)
- [Future Improvements](#future-improvements)
- [Credits](#credits)

---

## Overview

Campus animal groups such as CAPWA UP and FOCA UP care for the animals living on campus. Their records (vaccinations, sterilization, locations, rescue cases) are usually scattered across spreadsheets and group chats. People who meet an animal on campus have no quick way to check whether it is vaccinated.

Paw-rtal puts this information in one system with role-based access:

1. **Volunteers** register animals with a photo, location, description and status, and keep their health records up to date.
2. **Anyone with an account** can search the animal directory and submit reports (sightings, feeding, injuries, illness, lost and found), with an optional photo.
3. Reports start as **Pending** until a volunteer or admin **validates** or **rejects** them.
4. The **Reports and Analytics** page summarizes the population, vaccination and sterilization rates, adoptions and report activity, and can be downloaded as CSV.

---

## Key Features

### Dashboard and Navigation
- Summary cards: total animals, pending reports, animals under treatment, adopted animals.
- Recent reports and recently registered animals, with photos.
- Green sidebar menu that shows only the pages the signed-in role can use. On phones it collapses into a ☰ menu.

### Login and Authentication
- Login, registration, password reset and profile pages (Laravel Breeze).
- New accounts that register themselves get the **Viewer** role automatically.
- Login page with a photo of two campus cats. It appears as a side panel on large screens and a banner above the form on phones and tablets.

### Animal Directory
- Photo cards for every registered animal, with animal IDs like `ANI-0001`.
- Search by name, ID, breed, color or markings.
- Filters by species, status and campus location, with pagination.

### Animal Profile
- Animal ID, name, species and breed, sex, physical description and photograph.
- Estimated birth year with an **automatically computed age**.
- Registration date, current status (Healthy, Under Treatment, Adopted, Missing) and recorded campus location.
- Health summary from the latest health record: vaccinated, neutered/spayed, healthy or sick.
- Volunteers and admins also see the animal's full health history and reports.

### Add and Edit Animals
- Register a new animal with a photo upload.
- Pick a campus location, or choose **+ Add new location…** to type a new one. It is saved to the locations table on submit, and a name that already exists is reused instead of duplicated.
- Update any detail, replace the photo, or change the animal's status.

### Reports Module
- Report form with seven categories: **Sighting, Feeding, Health Observation, Injury, Illness, Lost, Found**.
- Optional photo attachment, report date and time, campus location and the animal (if known).
- If the place is not listed, choose **+ Add new location…** in the location dropdown and type its name. The location is added to the database when the report is submitted.
- Validation workflow: **Pending → Validated / Rejected**, set by volunteers and admins.
- Viewers see only their own reports. Volunteers and admins can see, filter and manage all of them.

### Health Records
- Vaccination status, vaccine type and date, sterilization, health status (Healthy or Sick), treatment details and vet clinic.

### Reports and Analytics (custom feature)
- Total registered population and adoption rate.
- Population by species, by campus location and by status.
- Vaccination and sterilization status (from each animal's latest health record).
- Reports by category, by status and per month.
- New animals per month and the total population trend over the last 12 months.
- **Download CSV** with every statistic on the page.

### Records Management (Admin)
- Create, show, edit and delete for **users, roles, locations, report types and vet clinics**, plus animals, reports and health records.
- Safety checks: a report type that is still in use cannot be deleted, and an admin cannot delete their own account.

---

## Roles and Permissions

| Feature | Viewer | Volunteer | Admin |
| --- | :---: | :---: | :---: |
| Dashboard, animal directory, animal profiles | ✅ | ✅ | ✅ |
| Submit reports, see own reports | ✅ | ✅ | ✅ |
| See all reports, validate reports | | ✅ | ✅ |
| Register and edit animals, change status | | ✅ | ✅ |
| Health records (add, view, edit) | | ✅ | ✅ |
| Reports and Analytics, CSV export | | ✅ | ✅ |
| Delete animals, reports and health records | | | ✅ |
| Add a new location from the report or animal form | ✅ | ✅ | ✅ |
| Manage users, roles, locations, report types, vet clinics | | | ✅ |

**Volunteer** stands for the authorized organization representatives (for example CAPWA UP or FOCA UP members). **Viewer** is for students, staff, faculty and visitors.

Access is enforced by the `role` middleware (`app/Http/Middleware/EnsureRole.php`) on the route groups in `routes/web.php`. A blocked page returns **403 Forbidden**.

---

## Technology Stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 13 (PHP 8.3+) |
| Authentication | Laravel Breeze (Blade) |
| Front end | Blade templates, Tailwind CSS 3, Alpine.js 3 |
| Build tool | Vite with `laravel-vite-plugin` |
| Database | SQLite by default; MySQL also supported |
| File storage | Laravel `public` disk for animal and report photos |
| Testing | Pest 5 |

---

## Project Structure

```
upd-pawrtal/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PetController.php            # Animal directory, profiles, add/edit/delete, photo upload
│   │   │   ├── ReportController.php         # Report submission, validation, viewer-only filtering
│   │   │   ├── HealthRecordController.php   # Health records
│   │   │   ├── AnalyticsController.php      # Reports and Analytics page + CSV export
│   │   │   ├── DashboardController.php      # Dashboard cards and recent activity
│   │   │   ├── UserController.php           # Admin user management and role assignment
│   │   │   ├── RoleController.php           # Roles (soft deletes)
│   │   │   ├── LocationController.php       # Campus locations
│   │   │   ├── ReportTypeController.php     # Report categories
│   │   │   ├── VetClinicController.php      # Vet clinics
│   │   │   └── Auth/                        # Breeze login, registration, password reset
│   │   └── Middleware/EnsureRole.php        # role:Admin,Volunteer access check
│   └── Models/                              # Pet, Report, HealthRecord, Location, ReportType, VetClinic, Role, User
├── bootstrap/app.php                        # Registers the `role` middleware alias
├── database/
│   ├── migrations/                          # Tables (see Database Schema)
│   └── seeders/
│       ├── DatabaseSeeder.php               # Roles, users, the 11 campus animals, health records, reports
│       └── photos/                          # Animal photos copied into storage when seeding
├── public/images/                           # Logo and login page image
├── resources/
│   ├── css/app.css                          # Tailwind + shared classes (.card, .btn, .table, ...)
│   └── views/
│       ├── layouts/                         # app (sidebar), guest (login + image), navigation
│       ├── animals/                         # index (directory), show (profile), create, edit, _form
│       ├── reports/                         # index, show, create, edit (validate), _form
│       ├── health-records/                  # index, show, create, edit, _form
│       ├── analytics/index.blade.php        # Reports and Analytics page
│       ├── components/location-select.blade.php  # Location dropdown with "+ Add new location…"
│       ├── dashboard.blade.php
│       └── users/, role/, locations/, report-types/, vet-clinics/
├── routes/web.php                           # All routes, grouped by role
├── tests/Feature/RoleAccessTest.php         # Role access, search, reports, validation, new locations, CSV tests
└── CREDITS.md                               # Image sources and licenses
```

---

## Prerequisites

**With Laravel Herd (Windows or macOS, recommended):**
- [Laravel Herd](https://herd.laravel.com/). The free version includes PHP and Composer.
- [Node.js](https://nodejs.org/) 18+ and npm (Herd can also manage Node versions for you).
- Git

**Without Herd:** PHP 8.3+ (with the `pdo_sqlite`, `gd`, `mbstring` and `fileinfo` extensions), Composer, and Node.js 18+.

---

## Installation with Laravel Herd

Herd serves every folder inside its **Herd folder** as a website at `http://<folder-name>.test`. Your Herd folder is:

| OS | Herd folder |
| --- | --- |
| macOS | `~/Herd` |
| Windows | `%USERPROFILE%\Herd` (for example `C:\Users\you\Herd`) |

### 1. Get the project into the Herd folder

Use **one** of these three options. All of them should end with a folder named **`upd-pawrtal`** inside your Herd folder.

**Option A: Clone with HTTPS** (easiest, no setup needed)

```bash
cd ~/Herd                     # Windows: cd %USERPROFILE%\Herd
git clone https://github.com/germanica-1/upd-pawrtal.git
cd upd-pawrtal
```

**Option B: Clone with SSH** (only if you have an SSH key added to your GitHub account)

```bash
cd ~/Herd                     # Windows: cd %USERPROFILE%\Herd
git clone git@github.com:germanica-1/upd-pawrtal.git
cd upd-pawrtal
```

**Option C: Download ZIP** (no Git needed)

1. On the [repository page](https://github.com/germanica-1/upd-pawrtal), click **Code → Download ZIP**.
2. Extract the ZIP into your Herd folder. It extracts as **`upd-pawrtal-main`**.
3. **Rename the folder to `upd-pawrtal`.** Herd names the site after the folder, so without renaming the site is `http://upd-pawrtal-main.test` and `APP_URL` in `.env` won't match.
4. Open a terminal inside the folder:

```bash
cd ~/Herd/upd-pawrtal         # Windows: cd %USERPROFILE%\Herd\upd-pawrtal
```

> A ZIP download is a one-time copy. It can't receive updates with `git pull`, so download a new ZIP when the project changes.

### 2. Install PHP and JavaScript dependencies

```bash
composer install
npm install
```

### 3. Create the environment file and app key

```bash
cp .env.example .env          # Windows (Command Prompt): copy .env.example .env
php artisan key:generate
```

`.env.example` already uses SQLite and sets `APP_URL=http://upd-pawrtal.test`. If your project folder has a different name (for example `upd-pawrtal-main` from a ZIP download), change `APP_URL` to `http://<your-folder-name>.test`.

### 4. Create the database and load the data

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
```

This creates all tables and loads the team's records: the three roles, 5 accounts, 9 campus locations, 11 animals with photos (Banlag, Brownie, Pol, Chichay, Bantay, Mingming, Choco, Persia, Bruno, Albert and Ilap), 10 health records and 10 reports.

### 5. Link the photo storage folder

```bash
php artisan storage:link
```

Without this step, animal and report photos will not show.

### 6. Build the front-end assets

```bash
npm run build
```

While editing CSS or Blade files, run `npm run dev` instead so changes show up right away.

### 7. Open the site

Go to **http://upd-pawrtal.test** and sign in with one of the [demo accounts](#demo-accounts).

> If the site does not open, check that the project folder is inside the Herd folder and appears under **Herd → Sites**. You can also run `herd link` inside the project folder.

---

## Installation without Herd (Linux)

Herd is only available for Windows and macOS. On Linux, install PHP and Composer with [php.new](https://php.new) (Laravel's recommended installer) or your package manager. Get the code with any of the three options in [step 1](#1-get-the-project-into-the-herd-folder) (HTTPS, SSH or ZIP), placed in any folder, then use Laravel's built-in server:

```bash
cd upd-pawrtal                # the cloned or extracted project folder
composer install
npm install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Set `APP_URL=http://localhost:8000` in `.env`, then open **http://localhost:8000**.

---

## Configuration

Settings live in `.env`, which is git-ignored. The values that matter for this project:

| Variable | Default | Notes |
| --- | --- | --- |
| `APP_NAME` | `"UP Diliman Paw-rtal"` | Shown in the browser tab |
| `APP_URL` | `http://upd-pawrtal.test` | Must match the address you open the site on, or photo links break |
| `DB_CONNECTION` | `sqlite` | The database file is `database/database.sqlite` |
| `MAIL_MAILER` | `log` | Password reset emails are written to `storage/logs/laravel.log` instead of being sent |

The app timezone is set to **Asia/Manila** in `config/app.php`, so report dates and times use Philippine time.

### Using MySQL instead of SQLite

With **Herd Pro** (or DBngin, XAMPP, etc.), create a database and update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=upd_pawrtal
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate:fresh --seed`.

### Sharing your data with teammates

The database and uploaded photos are **not** in the repository. A fresh clone only gets the data built into the seeder. To give a teammate the animals, reports and accounts you entered, send them these two items (SQLite only):

| Copy from your project | To the same place in theirs |
| --- | --- |
| `database/database.sqlite` | `database/database.sqlite` |
| `storage/app/public/` (the `pets/` and `reports/` folders) | `storage/app/public/` |

Their project must already be set up (steps 1 to 6 above). Then they run `php artisan migrate` to apply any newer migrations, and their site shows your data. Back up their own `database.sqlite` first if they want to keep it.

Do **not** run `php artisan migrate:fresh --seed` after copying, because it replaces everything with the seeder data and deletes the uploaded photos.

---

## Demo Accounts

The seeder creates these accounts. The password for all of them is **`password`**.

| Role | Email | Name |
| --- | --- | --- |
| Admin | `admin@up.edu.ph` | Miraz De Castro |
| Volunteer | `volunteer@up.edu.ph` | Maria Santos |
| Volunteer | `carlo@up.edu.ph` | Carlo Reyes |
| Viewer | `viewer@up.edu.ph` | Angela Cruz |
| Viewer | `mrdecastro@up.edu.ph` | Miraz |

To reset everything back to the seeder data at any time:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ This deletes **all** data, including uploaded photos, and recreates the seeded records.

---

## Walkthrough

A suggested order for presenting the system:

### 1. Login page
Show the role-based login page. Mention that self-registered accounts become Viewers.

### 2. As a Viewer (`viewer@up.edu.ph`)
1. **Dashboard**: the summary cards and "My Recent Reports".
2. **Animal Directory**: search for `ANI-0001` or `Banlag`, then filter by species (Cat/Dog), status or location.
3. Open **Banlag's profile**: animal ID, photo, computed age, description, status, location, and whether Banlag is vaccinated and neutered.
4. Click **Report about Banlag**, choose a category such as *Sighting*, set the location and time, attach a photo and submit. The report shows as **Pending**.
5. Open `/analytics` in the address bar to show that Viewers get **403 Forbidden**.

### 3. As a Volunteer (`volunteer@up.edu.ph`)
1. **Animal Directory → Register Animal**: add a new animal with a photo. In **Campus Location**, choose **+ Add new location…** and type a new place to show that it is added on the spot.
2. **Edit / Change Status**: change it to *Under Treatment*.
3. **Add Health Record**: mark vaccinated and neutered, and add treatment details.
4. **Reports**: find the Viewer's report, click **Edit / Validate** and set it to **Validated**.
5. **Analytics**: walk through the charts, then click **Download CSV**.

### 4. As an Admin (`admin@up.edu.ph`)
1. **Users**: change a user's role, then show that the new role applies when that user signs in.
2. **Roles, Locations, Report Types, Vet Clinics**: show, edit and delete on each table.
3. Delete an animal, a report and a health record.
4. Try deleting the *Sighting* report type to show that categories still in use are protected.

---

## Code Submission Guide

Where to find each item for the course's code submission bin:

| # | Item | File(s) |
|---|---|---|
| 5 | Migration | `database/migrations/2026_10_26_155010_create_pets_table.php` (others in the same folder) |
| 6 | Controller (show, edit, update, destroy + all functions) | `app/Http/Controllers/PetController.php` |
| 7 | Model (fillable + relationships) | `app/Models/Pet.php` |
| 8 | Views (archive file) | Zip the `resources/views/` folder (e.g. `animals/index.blade.php`) |
| 9 | Routes | `routes/web.php` |
| 10 | Custom feature: Reports & Analytics + CSV export | Controller `app/Http/Controllers/AnalyticsController.php`; models `app/Models/Pet.php`, `Report.php`, `HealthRecord.php`; view `resources/views/analytics/index.blade.php` |

---

## Database Schema

Column names follow the project's ERD (`ANI_`, `REP_`, `HLT_`, `LOC_`, `TYPE_`, `VET_` prefixes). Migrations are in `database/migrations/`.

**`pets`** (animals)

| Column | Type | Notes |
| --- | --- | --- |
| `ANI_ID` | increments | Primary key. Shown as `ANI-0001` |
| `USER_ID` | FK → `users.id` | Who registered the animal (nullable) |
| `LOC_ID` | FK → `locations.LOC_ID` | Campus location (nullable) |
| `ANI_Name`, `ANI_Species` | string | Required |
| `ANI_Breed`, `ANI_Sex`, `ANI_Color`, `ANI_Markings`, `ANI_Size`, `ANI_Personality` | string | Optional |
| `ANI_BirthYear` | small integer | Age is computed from it |
| `ANI_Description` | text | Physical description |
| `ANI_Status` | string | Healthy, Under Treatment, Adopted or Missing |
| `ANI_RegistrationDate` | date | |
| `ANI_Photo` | string | Path on the `public` disk |

**`reports`**: `REP_ID`, `ANI_ID` (nullable, for unknown animals), `USER_ID`, `TYPE_ID`, `LOC_ID`, `REP_Date` (datetime), `REP_Details`, `REP_Photo`, `REP_Status` (Pending, Validated or Rejected).

**`health_records`**: `HLT_ID`, `ANI_ID`, `VET_ID` (nullable), `USER_ID`, `HLT_VaccinationStatus`, `HLT_VaccineType`, `HLT_VaccinationDate`, `HLT_SterilizationStatus` (boolean), `HLT_TreatmentDetails`, `HLT_HealthStatus` (Healthy or Sick), `HLT_DateRecorded`. Deleted together with their animal.

**`locations`**: `LOC_ID`, `LOC_Name`, `LOC_Description`.

**`report_types`**: `TYPE_ID`, `TYPE_Name`, `TYPE_Description`.

**`vet_clinics`**: `VET_ID`, `VET_Name`, `VET_Address`, `VET_ContactNumber`, `VET_Email`, `VET_OperatingHours`, `VET_EmergencyService` (boolean), `VET_DoctorName`.

**`roles`**: `id`, `role_name`, `role_description`, timestamps, `deleted_at` (soft deletes).

**`users`**: the standard Laravel users table plus `contact_number` and `role_id` (FK → `roles.id`).

---

## Running the Tests

```bash
php artisan test
```

The feature tests in `tests/Feature/` cover login and registration (Breeze), role access for every role, search by animal ID, age calculation, report submission and ownership, report validation, adding new locations from the forms, and the CSV export. They use an in-memory SQLite database and a fake storage disk, so they do not touch your data.

---

## Troubleshooting

| Problem | Likely cause and fix |
| --- | --- |
| `Vite manifest not found` error | The front-end assets were not built. Run `npm run build`, or keep `npm run dev` running. |
| Animal photos show as broken images | Run `php artisan storage:link`. If you moved or renamed the project folder, the old link points to the old location: delete `public/storage` and run `php artisan storage:link` again. Also check that `APP_URL` in `.env` matches the address in your browser. On Windows, if `storage:link` fails, run the terminal as Administrator or turn on Developer Mode. |
| `Database file at path ... does not exist` | Create it with `php -r "touch('database/database.sqlite');"`, then run `php artisan migrate --seed`. |
| `no such table` errors | Migrations have not run. Run `php artisan migrate --seed`. |
| `http://upd-pawrtal.test` does not open | The folder is not in the Herd folder, or it has a different name. Check **Herd → Sites**, or run `herd link` inside the project. |
| A page shows **403 Forbidden** | The signed-in role is not allowed to use that page. See [Roles and Permissions](#roles-and-permissions). |
| A user can't open anything beyond the Viewer pages after their role was deleted | Deleting a role soft-deletes it, and its users lose access. Assign them a new role under **Users**. |
| Report rejected with "must be a date before or equal to now" | The report time is in the future. The app uses Philippine time (Asia/Manila). |
| Password reset email never arrives | `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log`. Configure a real mail server in `.env` to send them. |
| Styles look broken after editing Blade files | Tailwind only includes classes it finds in the source. Run `npm run build` again, or use `npm run dev`. |

---

## Known Limitations

- **Adoption statistics** come from the animal's current status (*Adopted*). There is no separate adoption record with dates or adopters.
- **The population trend** counts registrations over time. Animals that leave campus or are deleted are not subtracted from earlier months.
- **Emails are not sent** by default (`MAIL_MAILER=log`).
- **Feeding logs, monitoring logs and a campus map**, described in the project proposal, are not implemented.
- `php artisan migrate:fresh --seed` deletes all uploaded photos, because it rebuilds the seeder data from scratch.

---

## Future Improvements

- Adoption records (adopter, date, follow-up), with adoption rates per semester.
- Feeding logs and monitoring observations, as planned in the proposal.
- A campus map that shows where animals are usually seen.
- Email notifications to volunteers when a new injury or illness report comes in.
- PDF export of the analytics page, and charts with more detail.
- Account status (active or inactive) for users.

---

## Credits

- Animal photos (`database/seeders/photos/`) were provided by the project team. See [`CREDITS.md`](CREDITS.md).
- Login page photo (`public/images/login-hero.jpg`) provided by the project team.
- Developed for **LIS 161** at the **UP School of Library and Information Studies**, 2nd semester, AY 2025–2026.
