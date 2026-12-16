@extends('layouts.app')

@section('title', 'Detail Imunisasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4>Detail Imunisasi</h4>
        <p class="text-muted mb-0">Informasi lengkap riwayat imunisasi balita.</p>
    </div>

    <a href="{{ route('immunizations.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        Informasi Imunisasi
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Nama Balita</div>
            <div class="col-md-8">{{ $immunization->child->name ?? '-' }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">NIK Balita</div>
            <div class="col-md-8">{{ $immunization->child->nik ?? '-' }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Nama Vaksin</div>
            <div class="col-md-8">{{ $immunization->vaccine_name }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Dosis Ke-</div>
            <div class="col-md-8">{{ $immunization->dose_number }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Jadwal</div>
            <div class="col-md-8">{{ $immunization->scheduled_date?->format('d-m-Y') ?? '-' }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Pemberian</div>
            <div class="col-md-8">{{ $immunization->given_date?->format('d-m-Y') ?? '-' }}</div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Status Imunisasi</div>
            <div class="col-md-8">
                @if ($immunization->status == 'scheduled')
                    <span class="badge bg-warning text-dark">Terjadwal</span>
                @elseif ($immunization->status == 'completed')
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-danger">Terlewat</span>
                @endif
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Catatan</div>
            <div class="col-md-8">{{ $immunization->notes ?: '-' }}</div>
        </div>
    </div>

    <div class="card-footer d-flex gap-2">
        <a href="{{ route('immunizations.edit', $immunization) }}"
           class="btn btn-warning">
            Edit Data
        </a>

        <form action="{{ route('immunizations.destroy', $immunization) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus data imunisasi ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                Hapus Data
            </button>
        </form>
    </div>
</div>

{{-- TABEL RIWAYAT IMUNISASI BALITA --}}
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        Riwayat Imunisasi {{ $immunization->child->name ?? '' }}
    </div>

    <div class="card-body">
        @if ($history->isEmpty())
            <p class="text-muted mb-0">Belum ada riwayat imunisasi.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Vaksin</th>
                            <th>Dosis</th>
                            <th>Tanggal Jadwal</th>
                            <th>Tanggal Pemberian</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($history as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->vaccine_name }}</td>
                                <td>{{ $item->dose_number }}</td>
                                <td>{{ $item->scheduled_date?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $item->given_date?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($item->status == 'scheduled')
                                        <span class="badge bg-warning text-dark">Terjadwal</span>
                                    @elseif ($item->status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Terlewat</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection