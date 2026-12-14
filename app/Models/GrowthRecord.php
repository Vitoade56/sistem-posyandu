<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthRecord extends Model
{
    protected $fillable = [
        'child_id',
        'examined_at',
        'weight',
        'height',
        'head_circumference',
        'nutrition_status',
        'notes',
    ];

    protected $casts = [
        'examined_at' => 'date',
        'weight' => 'float',
        'height' => 'float',
        'head_circumference' => 'float',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}