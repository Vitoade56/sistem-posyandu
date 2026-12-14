<?php

namespace App\Models\Concerns;

use App\Models\GrowthRecord;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Ditambahkan ke model Child (Anggota 1) tanpa mengubah isinya. */
trait HasGrowthRecords
{
    public function initializeHasGrowthRecords(): void
    {
        $this->mergeCasts(['birth_date' => 'date']);
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function latestRecord(): HasOne
    {
        return $this->hasOne(GrowthRecord::class)->latestOfMany('examined_at');
    }

    /** Usia (bulan penuh) pada tanggal pemeriksaan tertentu. */
    public function ageInMonthsAt($date): int
    {
        return (int) floor(abs(Carbon::parse($this->birth_date)->diffInMonths(Carbon::parse($date))));
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}