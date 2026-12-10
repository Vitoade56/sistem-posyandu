<?php

namespace App\Http\Controllers;

use App\Http\Requests\GrowthRecordRequest;
use App\Models\Child;
use App\Models\GrowthRecord;
use App\Services\NutritionStatusService;
use Illuminate\Http\Request;

class GrowthRecordController extends Controller
{
    public function __construct(private NutritionStatusService $nutrition)
    {
    }

    /** Dashboard ringkasan monitoring gizi. */
    public function dashboard()
    {
        $children = Child::with('latestRecord')->get();

        $statusCounts = $children
            ->map(fn ($c) => $c->latestRecord?->nutrition_status ?? 'Belum diperiksa')
            ->countBy()
            ->sortKeys();

        $latest = GrowthRecord::with('child')->latest('examined_at')->latest('id')->take(5)->get();

        return view('growth-records.dashboard', [
            'totalChildren' => $children->count(),
            'totalRecords' => GrowthRecord::count(),
            'statusCounts' => $statusCounts,
            'latest' => $latest,
        ]);
    }

    /** Daftar pemeriksaan + filter tanggal + pencarian nama/NIK. */
    public function index(Request $request)
    {
        $records = GrowthRecord::with('child')
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->whereHas('child', fn ($c) => $c->where('name', 'like', "%{$s}%")
                    ->orWhere('nik', 'like', "%{$s}%"));
            })
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('examined_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('examined_at', '<=', $request->date_to))
            ->latest('examined_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('growth-records.index', compact('records'));
    }

    public function create(Request $request)
    {
        return view('growth-records.create', [
            'children' => Child::orderBy('name')->get(),
            'selectedChild' => $request->query('child_id'),
        ]);
    }

    public function store(GrowthRecordRequest $request)
    {
        $data = $request->validated();
        $data['nutrition_status'] = $this->statusFor($data);

        GrowthRecord::create($data);

        return redirect()->route('growth-records.index')
            ->with('success', 'Data pemeriksaan berhasil disimpan.');
    }

    public function show(GrowthRecord $growthRecord)
    {
        $growthRecord->load('child');
        $child = $growthRecord->child;

        $assessment = $this->nutrition->assess(
            $child->gender,
            $child->ageInMonthsAt($growthRecord->examined_at),
            $growthRecord->weight,
            $growthRecord->height
        );

        return view('growth-records.show', [
            'record' => $growthRecord,
            'assessment' => $assessment,
        ]);
    }

    public function edit(GrowthRecord $growthRecord)
    {
        return view('growth-records.edit', [
            'record' => $growthRecord,
            'children' => Child::orderBy('name')->get(),
        ]);
    }

    public function update(GrowthRecordRequest $request, GrowthRecord $growthRecord)
    {
        $data = $request->validated();
        $data['nutrition_status'] = $this->statusFor($data);

        $growthRecord->update($data);

        return redirect()->route('growth-records.show', $growthRecord)
            ->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    public function destroy(GrowthRecord $growthRecord)
    {
        $growthRecord->delete();

        return redirect()->route('growth-records.index')
            ->with('success', 'Data pemeriksaan berhasil dihapus.');
    }

    /** Riwayat pertumbuhan satu balita + grafik + perubahan BB/TB antar pemeriksaan. */
    public function history(Request $request, Child $child)
    {
        $records = $child->growthRecords()
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('examined_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('examined_at', '<=', $request->date_to))
            ->orderBy('examined_at')
            ->get();

        $previous = null;
        $rows = $records->map(function (GrowthRecord $r) use (&$previous, $child) {
            $row = [
                'record' => $r,
                'age_months' => $child->ageInMonthsAt($r->examined_at),
                'weight_change' => $previous ? round($r->weight - $previous->weight, 2) : null,
                'height_change' => $previous ? round($r->height - $previous->height, 1) : null,
            ];
            $previous = $r;

            return $row;
        });

        return view('growth-records.history', [
            'child' => $child,
            'rows' => $rows->reverse()->values(), // tabel: terbaru di atas
            'chart' => [
                'labels' => $records->map(fn ($r) => $r->examined_at->format('d/m/Y'))->all(),
                'weights' => $records->pluck('weight')->all(),
                'heights' => $records->pluck('height')->all(),
            ],
        ]);
    }

    private function statusFor(array $data): string
    {
        $child = Child::findOrFail($data['child_id']);

        return $this->nutrition->assess(
            $child->gender,
            $child->ageInMonthsAt($data['examined_at']),
            (float) $data['weight'],
            (float) $data['height']
        )['weight_status'];
    }
}