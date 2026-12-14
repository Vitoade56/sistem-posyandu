@extends('layouts.app')

@section('title', 'Data Imunisasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Data Imunisasi Balita</h4>
        <p class="text-muted mb-0">Kelola jadwal dan riwayat imunisasi balita.</p>
    </div>

    <a href="{{ route('immunizations.create') }}" class="btn btn-primary">
        + Tambah Imunisasi
    </a>
</div>

{{-- Pencarian dan filter --}}
<form method="GET" action="{{ route('immunizations.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari nama balita atau vaksin..."
        >
    </div>

    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>
                Terjadwal
            </option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                Selesai
            </option>
            <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>
                Terlewat
            </option>
        </select>
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('immunizations.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Tabel data imunisasi --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Nama Balita</th>
                    <th>Nama Vaksin</th>
                    <th>Dosis</th>
                    <th>Tanggal Jadwal</th>
                    <th>Tanggal Pemberian</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($immunizations as $immunization)
                    <tr>
                        <td>{{ $immunizations->firstItem() + $loop->index }}</td>
                        <td>{{ $immunization->child->name ?? '-' }}</td>
                        <td>{{ $immunization->vaccine_name }}</td>
                        <td>{{ $immunization->dose_number }}</td>
                        <td>{{ $immunization->scheduled_date?->format('d-m-Y') ?? '-' }}</td>
                        <td>{{ $immunization->given_date?->format('d-m-Y') ?? '-' }}</td>

                        <td>
                            @if ($immunization->status == 'scheduled')
                                <span class="badge bg-warning text-dark">Terjadwal</span>
                            @elseif ($immunization->status == 'completed')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Terlewat</span>
                            @endif
                        </td>

                        <td class="text-end text-nowrap">
                            <a href="{{ route('immunizations.show', $immunization) }}"
                               class="btn btn-sm btn-info text-white">
                                Detail
                            </a>

                            <a href="{{ route('immunizations.edit', $immunization) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('immunizations.destroy', $immunization) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data imunisasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data imunisasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $immunizations->links() }}
</div>
@endsection
