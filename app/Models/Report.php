<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    public const STATUSES = ['Pending', 'Validated', 'Rejected'];

    protected $primaryKey = 'REP_ID';

    public $timestamps = false;

    protected $fillable = [
        'ANI_ID',
        'USER_ID',
        'TYPE_ID',
        'LOC_ID',
        'REP_Date',
        'REP_Details',
        'REP_Photo',
        'REP_Status',
    ];

    protected function casts(): array
    {
        return ['REP_Date' => 'datetime'];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'ANI_ID', 'ANI_ID');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'USER_ID');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ReportType::class, 'TYPE_ID', 'TYPE_ID');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'LOC_ID', 'LOC_ID');
    }
}
