<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $primaryKey = 'LOC_ID';

    public $timestamps = false;

    protected $fillable = ['LOC_Name', 'LOC_Description'];

    /**
     * Swap the form's "new" choice for a real LOC_ID, reusing a location with the same name if one exists.
     *
     * @param  array<string, mixed>  $data  validated form data with optional LOC_ID and new_location keys
     * @return array<string, mixed>
     */
    public static function resolveFormChoice(array $data): array
    {
        if (($data['LOC_ID'] ?? null) === 'new') {
            $name = trim($data['new_location']);
            $location = static::whereRaw('LOWER(LOC_Name) = ?', [mb_strtolower($name)])->first()
                ?? static::create(['LOC_Name' => $name]);
            $data['LOC_ID'] = $location->LOC_ID;
        }

        unset($data['new_location']);

        return $data;
    }

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class, 'LOC_ID', 'LOC_ID');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'LOC_ID', 'LOC_ID');
    }
}
