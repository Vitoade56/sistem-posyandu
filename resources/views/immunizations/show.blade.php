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

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        Informasi Imunisasi
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Nama Balita</div>
            <div class="col-md-8">
                {{ $immunization->child->name ?? '-' }}
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">NIK Balita</div>
            <div class="col-md-8">
                {{ $immunization->child->nik ?? '-' }}
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Nama Vaksin</div>
            <div class="col-md-8">
                {{ $immunization->vaccine_name }}
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Dosis Ke-</div>
            <div class="col-md-8">
                {{ $immunization->dose_number }}
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Jadwal</div>
            <div class="col-md-8">
                {{ $immunization->scheduled_date?->format('d-m-Y') ?? '-' }}
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Pemberian</div>
            <div class="col-md-8">
                {{ $immunization->given_date?->format('d-m-Y') ?? '-' }}
            </div>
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
            <div class="col-md-8">
                {{ $immunization->notes ?: '-' }}
            </div>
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
@endsection
