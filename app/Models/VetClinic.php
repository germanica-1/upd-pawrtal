<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VetClinic extends Model
{
    protected $primaryKey = 'VET_ID';

    public $timestamps = false;

    protected $fillable = [
        'VET_Name',
        'VET_Address',
        'VET_ContactNumber',
        'VET_Email',
        'VET_OperatingHours',
        'VET_EmergencyService',
        'VET_DoctorName',
    ];

    protected function casts(): array
    {
        return ['VET_EmergencyService' => 'boolean'];
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class, 'VET_ID', 'VET_ID');
    }
}
