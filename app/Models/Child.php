<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $fillable = [
        'nik',
        'name',
        'birth_date',
        'gender',
        'birth_weight',
        'address',
        'mother_name',
    ];

    protected $casts = [
        'birth_date'   => 'date',
        'birth_weight' => 'decimal:2',
    ];

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    // Helper: label jenis kelamin
    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function immunizations()
    {
        return $this->hasMany(Immunization::class);
    }
}