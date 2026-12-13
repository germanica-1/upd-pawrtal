<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $primaryKey = 'LOC_ID';

    public $timestamps = false;

    protected $fillable = ['LOC_Name', 'LOC_Description'];

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class, 'LOC_ID', 'LOC_ID');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'LOC_ID', 'LOC_ID');
    }
}
