<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\GrowthRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MainDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_counts_from_database(): void
    {
        $child = Child::create([
            'nik' => '3201010101230001', 'name' => 'Aisyah', 'gender' => 'P',
            'birth_date' => now()->subMonths(12)->toDateString(),
            'birth_weight' => 3.2, 'address' => 'Jl. Contoh No. 1', 'mother_name' => 'Ibu Contoh',
        ]);
        GrowthRecord::create([
            'child_id' => $child->id, 'examined_at' => now()->toDateString(),
            'weight' => 8.9, 'height' => 74, 'nutrition_status' => 'Berat badan normal',
        ]);

        $this->get(route('main-dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Posyandu')
            ->assertSee('Data Balita')
            ->assertSee('Pemeriksaan Gizi')
            ->assertSee('Imunisasi')
            ->assertSee('Konsultasi')
            ->assertSee('Aisyah');
    }

    public function test_all_navigation_links_are_reachable(): void
    {
        $routes = ['main-dashboard', 'children.index', 'growth-records.dashboard', 'growth-records.index'];

        // modul anggota lain ikut diuji bila route-nya ada
        foreach (['immunizations.index', 'imunisasi.index', 'consultations.index', 'konsultasi.index'] as $name) {
            if (Route::has($name)) {
                $routes[] = $name;
            }
        }

        foreach ($routes as $name) {
            $status = $this->get(route($name))->getStatusCode();
            // 302 diterima: modul tersebut mungkin dilindungi login (Anggota 4)
            $this->assertContains($status, [200, 302], "Route {$name} mengembalikan status {$status}");
        }
    }
}