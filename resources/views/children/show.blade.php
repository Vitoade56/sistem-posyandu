
@extends('layouts.app')

@section('title', 'Detail Balita')

@section('content')

<h4 class="mb-3">Detail Balita</h4>

{{-- Informasi Balita --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>Informasi Data Balita</strong>
    </div>

    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width:200px">NIK</th>
                <td>{{ $child->nik }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $child->name }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ $child->birth_date->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Usia</th>
                <td>{{ $child->birth_date->diffForHumans(null, true) }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $child->gender_label }}</td>
            </tr>
            <tr>
                <th>Berat Badan Lahir</th>
                <td>{{ $child->birth_weight }} kg</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $child->address }}</td>
            </tr>
            <tr>
                <th>Nama Ibu/Wali</th>
                <td>{{ $child->mother_name }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer">
        <a href="{{ route('children.edit', $child) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('children.index') }}"
           class="btn btn-secondary">Kembali</a>
    </div>
</div>

{{-- Riwayat Imunisasi --}}
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Riwayat Imunisasi Balita</strong>

        <a href="{{ route('immunizations.create') }}"
           class="btn btn-primary btn-sm">
            + Tambah Imunisasi
        </a>
    </div>

    <div class="card-body">

        @php
            $immunizations = $child->immunizations()
                ->orderByDesc('scheduled_date')
                ->get();
        @endphp

        @if ($immunizations->count() > 0)

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Vaksin</th>
                            <th>Dosis</th>
                            <th>Tanggal Jadwal</th>
                            <th>Tanggal Pemberian</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($immunizations as $index => $immunization)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $immunization->vaccine_name }}</td>

                                <td>{{ $immunization->dose_number }}</td>

                                <td>
                                    {{ $immunization->scheduled_date
                                        ? $immunization->scheduled_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $immunization->given_date
                                        ? $immunization->given_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($immunization->status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif ($immunization->status == 'missed')
                                        <span class="badge bg-danger">Terlewat</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Terjadwal</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="alert alert-info mb-0">
                Belum ada riwayat imunisasi untuk balita ini.
            </div>
        @endif

    </div>
</div>

@endsection
