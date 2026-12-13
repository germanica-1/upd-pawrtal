<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    protected $primaryKey = 'HLT_ID';

    public $timestamps = false;

    protected $fillable = [
        'ANI_ID',
        'VET_ID',
        'USER_ID',
        'HLT_VaccinationStatus',
        'HLT_VaccineType',
        'HLT_VaccinationDate',
        'HLT_SterilizationStatus',
        'HLT_TreatmentDetails',
        'HLT_HealthStatus',
        'HLT_DateRecorded',
    ];

    protected function casts(): array
    {
        return [
            'HLT_VaccinationDate' => 'date',
            'HLT_DateRecorded' => 'date',
            'HLT_SterilizationStatus' => 'boolean',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'ANI_ID', 'ANI_ID');
    }

    public function vetClinic(): BelongsTo
    {
        return $this->belongsTo(VetClinic::class, 'VET_ID', 'VET_ID');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'USER_ID');
    }
}
