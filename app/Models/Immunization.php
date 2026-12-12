<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Immunization extends Model
{
    protected $fillable = [
        'child_id',
        'vaccine_name',
        'dose_number',
        'scheduled_date',
        'given_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'given_date' => 'date',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}