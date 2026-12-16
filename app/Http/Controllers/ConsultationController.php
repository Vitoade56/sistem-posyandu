<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    // Memeriksa role pengguna
    private function isBidan(): bool
    {
        return in_array(Auth::user()->role, ['bidan', 'admin']);
    }

    // Menampilkan daftar konsultasi
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Consultation::with(['user', 'child'])->latest();

        // Kader hanya melihat konsultasinya sendiri
        if ($user->role === 'kader') {
            $query->where('user_id', $user->id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $consultations = $query->paginate(10);
        $isBidan = $this->isBidan();

        return view('consultations.index', compact('consultations', 'isBidan'));
    }

    // Form pengajuan konsultasi
    public function create()
    {
        abort_unless(
            in_array(Auth::user()->role, ['admin', 'kader']),
            403,
            'Anda tidak memiliki akses.'
        );

        $children = Child::all();

        return view('consultations.create', compact('children'));
    }

    // Menyimpan pengajuan konsultasi
    public function store(Request $request)
    {
        abort_unless(
            in_array(Auth::user()->role, ['admin', 'kader']),
            403,
            'Anda tidak memiliki akses.'
        );

        $validated = $request->validate([
            'child_id' => 'nullable|exists:children,id',
            'tanggal_konsultasi' => 'required|date',
            'judul_konsultasi' => 'required|string|max:255',
            'pertanyaan' => 'required|string|min:10',
        ]);

        Consultation::create([
            'user_id' => Auth::id(),
            'child_id' => $validated['child_id'] ?? null,
            'tanggal_konsultasi' => $validated['tanggal_konsultasi'],
            'judul_konsultasi' => $validated['judul_konsultasi'],
            'pertanyaan' => $validated['pertanyaan'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('consultations.index')
            ->with('success', 'Pengajuan konsultasi berhasil dikirim.');
    }

    // Melihat detail konsultasi
    public function show(Consultation $consultation)
    {
        $user = Auth::user();

        // Kader hanya boleh melihat konsultasi miliknya
        if ($user->role === 'kader') {
            abort_unless(
                $consultation->user_id === $user->id,
                403,
                'Anda tidak memiliki akses ke konsultasi ini.'
            );
        }

        $isBidan = $this->isBidan();

        return view('consultations.show', compact('consultation', 'isBidan'));
    }

    // Form edit konsultasi
    public function edit(Consultation $consultation)
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'admin' ||
            ($user->role === 'kader' &&
             $consultation->user_id === $user->id &&
             $consultation->status === 'Menunggu'),
            403,
            'Anda tidak memiliki akses untuk mengedit konsultasi ini.'
        );

        $children = Child::all();

        return view('consultations.edit', compact('consultation', 'children'));
    }

    // Memperbarui konsultasi atau memberikan balasan Bidan
    public function update(Request $request, Consultation $consultation)
    {
        $user = Auth::user();

        // Balasan hanya untuk Admin dan Bidan
        if ($request->has('jawaban_bidan')) {
            abort_unless($this->isBidan(), 403, 'Hanya Bidan atau Admin yang boleh membalas.');

            $validated = $request->validate([
                'jawaban_bidan' => 'required|string',
                'status' => 'required|in:Menunggu,Diproses,Selesai',
            ]);

            $consultation->update([
                'jawaban_bidan' => $validated['jawaban_bidan'],
                'status' => $validated['status'],
            ]);

            return redirect()->route('consultations.show', $consultation)
                ->with('success', 'Balasan dan status konsultasi berhasil diperbarui.');
        }

        // Edit pertanyaan hanya untuk Admin atau pemilik konsultasi
        abort_unless(
            $user->role === 'admin' ||
            ($user->role === 'kader' &&
             $consultation->user_id === $user->id &&
             $consultation->status === 'Menunggu'),
            403,
            'Anda tidak memiliki akses untuk mengubah konsultasi ini.'
        );

        $validated = $request->validate([
            'child_id' => 'nullable|exists:children,id',
            'tanggal_konsultasi' => 'required|date',
            'judul_konsultasi' => 'required|string|max:255',
            'pertanyaan' => 'required|string|min:10',
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.index')
            ->with('success', 'Pertanyaan konsultasi berhasil diperbarui.');
    }

    // Menghapus konsultasi
    public function destroy(Consultation $consultation)
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'admin' ||
            ($user->role === 'kader' &&
             $consultation->user_id === $user->id),
            403,
            'Anda tidak memiliki akses untuk menghapus konsultasi ini.'
        );

        $consultation->delete();

        return redirect()->route('consultations.index')
            ->with('success', 'Data konsultasi berhasil dihapus.');
    }
}