<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportType extends Model
{
    protected $primaryKey = 'TYPE_ID';

    public $timestamps = false;

    protected $fillable = ['TYPE_Name', 'TYPE_Description'];

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'TYPE_ID', 'TYPE_ID');
    }
}
