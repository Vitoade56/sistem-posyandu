<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\GrowthRecord;

/** Dashboard utama: ringkasan semua modul + navigasi. */
class MainDashboardController extends Controller
{
    // Diisi otomatis oleh skrip (kosong = modul belum ada)
    private const IMMUNIZATION_ROUTE = 'immunizations.index';
    private const CONSULTATION_ROUTE = '';

    public function __invoke()
    {
        $modules = [
            [
                'title' => 'Data Balita',
                'count' => $this->countOf(Child::class),
                'route' => 'children.index',
                'desc' => 'Data balita dan NIK',
            ],
            [
                'title' => 'Pemeriksaan Gizi',
                'count' => $this->countOf(GrowthRecord::class),
                'route' => 'growth-records.index',
                'desc' => 'Berat, tinggi, dan status gizi',
            ],
            [
                'title' => 'Imunisasi',
                'count' => $this->countOf('App\\Models\\Immunization'),
                'route' => self::IMMUNIZATION_ROUTE ?: null,
                'desc' => 'Catatan imunisasi balita',
            ],
            [
                'title' => 'Konsultasi',
                'count' => $this->countOf('App\\Models\\Consultation'),
                'route' => self::CONSULTATION_ROUTE ?: null,
                'desc' => 'Konsultasi orang tua',
            ],
        ];

        $latest = GrowthRecord::with('child')
            ->latest('examined_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('main-dashboard', compact('modules', 'latest'));
    }

    /** Hitung data sebuah model; null jika model/tabelnya belum ada. */
    private function countOf(string $class): ?int
    {
        if (! class_exists($class)) {
            return null;
        }

        try {
            return $class::count();
        } catch (\Throwable $e) {
            return null;
        }
    }
}