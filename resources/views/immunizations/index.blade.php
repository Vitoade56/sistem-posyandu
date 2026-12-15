
@extends('layouts.app')

@section('title', 'Data Imunisasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Data Imunisasi Balita</h4>
        <p class="text-muted mb-0">
            Kelola jadwal dan riwayat imunisasi balita.
        </p>
    </div>

    <a href="{{ route('immunizations.create') }}" class="btn btn-primary">
        + Tambah Imunisasi
    </a>
</div>

{{-- Ringkasan status --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-success shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Imunisasi Selesai</h6>
                <h2 class="text-success mb-0">{{ $totalCompleted }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-warning shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Masih Terjadwal</h6>
                <h2 class="text-warning mb-0">{{ $totalScheduled }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-danger shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Terlambat</h6>
                <h2 class="text-danger mb-0">{{ $totalOverdue }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- Pengingat jadwal 7 hari ke depan --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <strong>Pengingat Jadwal Imunisasi</strong>
    </div>

    <div class="card-body">

        <p class="text-muted">
            Daftar imunisasi yang dijadwalkan dalam 7 hari ke depan.
        </p>

        @if ($upcomingImmunizations->count() > 0)

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Balita</th>
                            <th>Nama Vaksin</th>
                            <th>Tanggal Jadwal</th>
                            <th>Sisa Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($upcomingImmunizations as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->child->name ?? '-' }}</td>
                                <td>{{ $item->vaccine_name }}</td>
                                <td>
                                    {{ $item->scheduled_date?->format('d-m-Y') ?? '-' }}
                                </td>
                                <td>
                                    @if ($item->scheduled_date->isToday())
                                        <span class="badge bg-warning text-dark">
                                            Hari ini
                                        </span>
                                    @else
                                        {{ now()->startOfDay()->diffInDays(
                                            $item->scheduled_date->startOfDay()
                                        ) }} hari lagi
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="alert alert-info mb-0">
                Tidak ada jadwal imunisasi dalam 7 hari ke depan.
            </div>
        @endif

    </div>
</div>

{{-- Pencarian dan filter --}}
<form method="GET"
      action="{{ route('immunizations.index') }}"
      class="row g-2 mb-3">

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

            <option value="scheduled"
                @selected(request('status') == 'scheduled')>
                Terjadwal
            </option>

            <option value="completed"
                @selected(request('status') == 'completed')>
                Selesai
            </option>

            <option value="missed"
                @selected(request('status') == 'missed')>
                Terlambat / Terlewat
            </option>
        </select>
    </div>

    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">
            Cari
        </button>

        <a href="{{ route('immunizations.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>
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

                    @php
                        $isOverdue = $immunization->status === 'scheduled'
                            && $immunization->scheduled_date->lt(today());
                    @endphp

                    <tr>
                        <td>
                            {{ $immunizations->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $immunization->child->name ?? '-' }}</td>

                        <td>{{ $immunization->vaccine_name }}</td>

                        <td>{{ $immunization->dose_number }}</td>

                        <td>
                            {{ $immunization->scheduled_date?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $immunization->given_date?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            @if ($immunization->status === 'completed')

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @elseif ($isOverdue)

                                <span class="badge bg-danger">
                                    Terlambat
                                </span>

                            @elseif ($immunization->status === 'missed')

                                <span class="badge bg-danger">
                                    Terlewat
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    Terjadwal
                                </span>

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
