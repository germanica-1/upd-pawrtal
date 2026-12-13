<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pet extends Model
{
    public const STATUSES = ['Healthy', 'Under Treatment', 'Adopted', 'Missing'];

    public const SEXES = ['Male', 'Female', 'Unknown'];

    protected $table = 'pets';

    protected $primaryKey = 'ANI_ID';

    public $timestamps = false;

    protected $fillable = [
        'USER_ID',
        'LOC_ID',
        'ANI_Name',
        'ANI_Species',
        'ANI_Breed',
        'ANI_Sex',
        'ANI_BirthYear',
        'ANI_Color',
        'ANI_Markings',
        'ANI_Size',
        'ANI_Personality',
        'ANI_Description',
        'ANI_Status',
        'ANI_RegistrationDate',
        'ANI_Photo',
    ];

    protected function casts(): array
    {
        return [
            'ANI_RegistrationDate' => 'date',
        ];
    }

    /**
     * Age in years, computed from the estimated birth year.
     */
    protected function age(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->ANI_BirthYear ? now()->year - $this->ANI_BirthYear : null);
    }

    /**
     * Display ID like "ANI-0001".
     */
    protected function code(): Attribute
    {
        return Attribute::get(fn (): string => 'ANI-'.str_pad((string) $this->ANI_ID, 4, '0', STR_PAD_LEFT));
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'LOC_ID', 'LOC_ID');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'USER_ID');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'ANI_ID', 'ANI_ID');
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class, 'ANI_ID', 'ANI_ID');
    }

    public function latestHealthRecord(): HasOne
    {
        return $this->hasOne(HealthRecord::class, 'ANI_ID', 'ANI_ID')->latestOfMany('HLT_DateRecorded');
    }
}
