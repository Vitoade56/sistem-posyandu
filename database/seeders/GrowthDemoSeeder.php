<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\GrowthRecord;
use App\Services\NutritionStatusService;
use Illuminate\Database\Seeder;

/** Data demo: 3 balita (lengkap dengan NIK) + riwayat pemeriksaan. */
class GrowthDemoSeeder extends Seeder
{
    public function run(): void
    {
        $service = new NutritionStatusService();

        $children = [
            ['nik' => '3201010101230001', 'name' => 'Aisyah Putri', 'birth_date' => now()->subMonths(14)->toDateString(), 'gender' => 'P',
                'data' => [[2, 8.4, 70.5], [8, 8.9, 74.0], [13, 9.1, 76.2]]],
            ['nik' => '3201010202220002', 'name' => 'Raka Pratama', 'birth_date' => now()->subMonths(26)->toDateString(), 'gender' => 'L',
                'data' => [[12, 8.0, 72.0], [18, 8.6, 77.5], [24, 9.3, 83.0]]],
            ['nik' => '3201010303210003', 'name' => 'Dewi Lestari', 'birth_date' => now()->subMonths(36)->toDateString(), 'gender' => 'P',
                'data' => [[24, 11.4, 86.0], [30, 12.6, 91.0], [35, 13.5, 94.5]]],
        ];

        foreach ($children as $row) {
            $child = Child::updateOrCreate(['nik' => $row['nik']], collect($row)->except('data')->all() + ['birth_weight' => 3.2, 'address' => 'Jl. Contoh No. 1', 'mother_name' => 'Ibu Contoh']);

            foreach ($row['data'] as [$ageMonths, $weight, $height]) {
                $date = $child->birth_date->copy()->addMonths($ageMonths);
                if ($date->isFuture()) {
                    continue;
                }
                GrowthRecord::updateOrCreate(
                    ['child_id' => $child->id, 'examined_at' => $date->toDateString()],
                    [
                        'weight' => $weight,
                        'height' => $height,
                        'nutrition_status' => $service->assess($child->gender, $ageMonths, $weight, $height)['weight_status'],
                        'notes' => 'Data demo',
                    ]
                );
            }
        }
    }
}