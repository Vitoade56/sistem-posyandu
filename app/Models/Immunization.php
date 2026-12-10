<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Immunization extends Model
{
    protected $fillable = [
        'child_id',
        'vaccine_name',
        'immunization_date',
        'dose_number',
        'officer_name',
        'notes',
    ];

    protected $casts = [
        'immunization_date' => 'date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}