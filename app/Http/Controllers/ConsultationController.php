<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Child;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConsultationController extends Controller
{
    private function getCurrentUserId()
    {
        if (Auth::check()) {
            return Auth::id();
        }

        // Fallback jika aplikasi belum mengaktifkan login
        $user = User::firstOrCreate(
            ['email' => 'warga@posyandu.test'],
            ['name' => 'Warga Posyandu', 'password' => Hash::make('password')]
        );

        return $user->id;
    }

    public function index(Request $request)
    {
        $query = Consultation::with(['user', 'child'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $consultations = $query->paginate(10);
        $isBidan = $request->query('role') === 'bidan' || ((Auth::user()->role ?? '') === 'bidan');

        return view('consultations.index', compact('consultations', 'isBidan'));
    }

    public function create()
    {
        $children = Child::all();
        return view('consultations.create', compact('children'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_id'           => 'nullable|exists:children,id',
            'tanggal_konsultasi' => 'required|date',
            'judul_konsultasi'   => 'required|string|max:255',
            'pertanyaan'         => 'required|string|min:10',
        ]);

        Consultation::create([
            'user_id'            => $this->getCurrentUserId(),
            'child_id'           => $validated['child_id'] ?? null,
            'tanggal_konsultasi' => $validated['tanggal_konsultasi'],
            'judul_konsultasi'   => $validated['judul_konsultasi'],
            'pertanyaan'         => $validated['pertanyaan'],
            'status'             => 'Menunggu',
        ]);

        return redirect()->route('consultations.index')
            ->with('success', 'Pengajuan konsultasi berhasil dikirim.');
    }

    public function show(Request $request, Consultation $consultation)
    {
        $isBidan = $request->query('role') === 'bidan' || ((Auth::user()->role ?? '') === 'bidan');
        return view('consultations.show', compact('consultation', 'isBidan'));
    }

    public function edit(Consultation $consultation)
    {
        $children = Child::all();
        return view('consultations.edit', compact('consultation', 'children'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        // Jika request berasal dari Form Balasan Bidan
        if ($request->has('jawaban_bidan')) {
            $validated = $request->validate([
                'jawaban_bidan' => 'required|string',
                'status'        => 'required|in:Menunggu,Diproses,Selesai',
            ]);

            $consultation->update([
                'jawaban_bidan' => $validated['jawaban_bidan'],
                'status'        => $validated['status'],
            ]);

            return redirect()->route('consultations.show', ['consultation' => $consultation->id, 'role' => 'bidan'])
                ->with('success', 'Balasan bidan dan status konsultasi berhasil diperbarui.');
        }

        // Jika Pengguna mengedit pertanyaannya sendiri
        $validated = $request->validate([
            'child_id'           => 'nullable|exists:children,id',
            'tanggal_konsultasi' => 'required|date',
            'judul_konsultasi'   => 'required|string|max:255',
            'pertanyaan'         => 'required|string|min:10',
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.index')
            ->with('success', 'Pertanyaan konsultasi berhasil diperbarui.');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()->route('consultations.index')
            ->with('success', 'Data konsultasi berhasil dihapus.');
    }
}