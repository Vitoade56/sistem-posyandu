<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Immunization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ImmunizationController extends Controller
{
    /**
     * Menampilkan daftar imunisasi dan statistik.
     */
    public function index(Request $request)
    {
        // Statistik imunisasi selesai
        $totalCompleted = Immunization::where('status', 'completed')->count();

        // Statistik imunisasi terjadwal
        $totalScheduled = Immunization::where('status', 'scheduled')->count();

        // Statistik imunisasi terlambat
        $totalOverdue = Immunization::where('status', 'scheduled')
            ->whereDate('scheduled_date', '<', now()->toDateString())
            ->count();

        // Pengingat imunisasi 7 hari ke depan
        $upcomingImmunizations = Immunization::with('child')
            ->where('status', 'scheduled')
            ->whereDate('scheduled_date', '>=', now()->toDateString())
            ->whereDate('scheduled_date', '<=', now()->addDays(7)->toDateString())
            ->orderBy('scheduled_date')
            ->get();

        // Mengambil data imunisasi
        $query = Immunization::with('child')->latest();

        // Pencarian nama balita atau vaksin
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('vaccine_name', 'like', "%{$search}%")
                    ->orWhereHas('child', function ($childQuery) use ($search) {
                        $childQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $immunizations = $query->paginate(10)->withQueryString();

        return view('immunizations.index', compact(
            'immunizations',
            'totalCompleted',
            'totalScheduled',
            'totalOverdue',
            'upcomingImmunizations'
        ));
    }

    /**
     * Menampilkan form tambah imunisasi.
     */
    public function create()
    {
        $children = Child::orderBy('name')->get();

        return view('immunizations.create', compact('children'));
    }

    /**
     * Menyimpan data imunisasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_id' => ['required', 'exists:children,id'],
            'vaccine_name' => ['required', 'string', 'max:255'],
            'dose_number' => ['required', 'integer', 'min:1', 'max:255'],
            'scheduled_date' => ['required', 'date'],
            'given_date' => [
                'nullable',
                'date',
                'required_if:status,completed',
                'after_or_equal:scheduled_date',
            ],
            'status' => [
                'required',
                Rule::in(['scheduled', 'completed', 'missed']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        Immunization::create($validated);

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Data imunisasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail imunisasi.
     */
    public function show(Immunization $immunization)
    {
        $immunization->load('child');

        return view('immunizations.show', compact('immunization'));
    }

    /**
     * Menampilkan form edit imunisasi.
     */
    public function edit(Immunization $immunization)
    {
        $children = Child::orderBy('name')->get();

        return view('immunizations.edit', compact(
            'immunization',
            'children'
        ));
    }

    /**
     * Memperbarui data imunisasi.
     */
    public function update(Request $request, Immunization $immunization)
    {
        $validated = $request->validate([
            'child_id' => ['required', 'exists:children,id'],
            'vaccine_name' => ['required', 'string', 'max:255'],
            'dose_number' => ['required', 'integer', 'min:1', 'max:255'],
            'scheduled_date' => ['required', 'date'],
            'given_date' => [
                'nullable',
                'date',
                'required_if:status,completed',
                'after_or_equal:scheduled_date',
            ],
            'status' => [
                'required',
                Rule::in(['scheduled', 'completed', 'missed']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $immunization->update($validated);

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Data imunisasi berhasil diperbarui.');
    }

    /**
     * Menghapus data imunisasi.
     */
    public function destroy(Immunization $immunization)
    {
        $immunization->delete();

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Data imunisasi berhasil dihapus.');
    }
}