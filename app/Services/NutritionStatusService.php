<?php

namespace App\Services;

/**
 * Menghitung Z-score & interpretasi status gizi balita
 * berdasarkan standar antropometri (BB/U dan TB/U).
 */
class NutritionStatusService
{
    public const OUT_OF_RANGE = 'Di luar rentang usia (0-60 bulan)';

    private array $standards;

    public function __construct(?array $standards = null)
    {
        $this->standards = $standards ?? config('growth_standards');
    }

    /** Z-score BB/U. Null jika usia di luar rentang. */
    public function weightForAgeZ(string $gender, int $ageMonths, float $weight): ?float
    {
        $ref = $this->reference('weight_for_age', $gender, $ageMonths);
        if ($ref === null) {
            return null;
        }
        [$minus2, $median, $plus1] = $ref;

        $sd = $weight < $median ? ($median - $minus2) / 2 : ($plus1 - $median);

        return round(($weight - $median) / $sd, 2);
    }

    /** Z-score TB/U. Null jika usia di luar rentang. */
    public function heightForAgeZ(string $gender, int $ageMonths, float $height): ?float
    {
        $ref = $this->reference('height_for_age', $gender, $ageMonths);
        if ($ref === null) {
            return null;
        }
        [$median, $sd] = $ref;

        return round(($height - $median) / $sd, 2);
    }

    public function weightForAgeCategory(?float $z): string
    {
        return match (true) {
            $z === null => self::OUT_OF_RANGE,
            $z < -3 => 'Berat badan sangat kurang',
            $z < -2 => 'Berat badan kurang',
            $z <= 1 => 'Berat badan normal',
            default => 'Risiko berat badan lebih',
        };
    }

    public function heightForAgeCategory(?float $z): string
    {
        return match (true) {
            $z === null => self::OUT_OF_RANGE,
            $z < -3 => 'Sangat pendek',
            $z < -2 => 'Pendek',
            $z <= 3 => 'Normal',
            default => 'Tinggi',
        };
    }

    /** Hasil lengkap untuk satu pemeriksaan. */
    public function assess(string $gender, int $ageMonths, float $weight, float $height): array
    {
        $wz = $this->weightForAgeZ($gender, $ageMonths, $weight);
        $hz = $this->heightForAgeZ($gender, $ageMonths, $height);

        return [
            'age_months' => $ageMonths,
            'weight_z' => $wz,
            'height_z' => $hz,
            'weight_status' => $this->weightForAgeCategory($wz),
            'height_status' => $this->heightForAgeCategory($hz),
        ];
    }

    /** Interpolasi linear antar titik usia referensi. */
    private function reference(string $indicator, string $gender, int $age): ?array
    {
        $rows = $this->standards[$indicator][$gender] ?? null;
        if ($rows === null || $age < 0 || $age > ($this->standards['max_age_months'] ?? 60)) {
            return null;
        }

        $ages = array_keys($rows);
        sort($ages);

        if (isset($rows[$age])) {
            return $rows[$age];
        }

        $lo = $hi = null;
        foreach ($ages as $a) {
            if ($a < $age) {
                $lo = $a;
            } elseif ($a > $age) {
                $hi = $a;
                break;
            }
        }
        if ($lo === null || $hi === null) {
            return null;
        }

        $ratio = ($age - $lo) / ($hi - $lo);

        return array_map(
            fn ($a, $b) => $a + ($b - $a) * $ratio,
            $rows[$lo],
            $rows[$hi]
        );
    }
}