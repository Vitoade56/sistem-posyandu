<?php

namespace Tests\Unit;

use App\Services\NutritionStatusService;
use PHPUnit\Framework\TestCase;

class NutritionStatusServiceTest extends TestCase
{
    private function service(): NutritionStatusService
    {
        return new NutritionStatusService(require __DIR__.'/../../config/growth_standards.php');
    }

    public function test_median_weight_is_normal_with_zero_z(): void
    {
        $r = $this->service()->assess('L', 12, 9.6, 75.7);
        $this->assertSame(0.0, $r['weight_z']);
        $this->assertSame('Berat badan normal', $r['weight_status']);
        $this->assertSame('Normal', $r['height_status']);
    }

    public function test_underweight_and_stunted(): void
    {
        $r = $this->service()->assess('P', 12, 6.0, 64.0);
        $this->assertSame('Berat badan sangat kurang', $r['weight_status']);
        $this->assertSame('Sangat pendek', $r['height_status']);
    }

    public function test_interpolates_between_reference_ages(): void
    {
        // usia 15 bulan (antara 12 & 18) -> median BB laki-laki = (9.6 + 10.9) / 2 = 10.25
        $this->assertSame(0.0, $this->service()->weightForAgeZ('L', 15, 10.25));
    }

    public function test_out_of_range_age(): void
    {
        $r = $this->service()->assess('L', 61, 18.0, 110.0);
        $this->assertNull($r['weight_z']);
        $this->assertSame(NutritionStatusService::OUT_OF_RANGE, $r['weight_status']);
    }

    public function test_overweight_risk(): void
    {
        $r = $this->service()->assess('L', 12, 12.5, 76.0);
        $this->assertSame('Risiko berat badan lebih', $r['weight_status']);
    }
}