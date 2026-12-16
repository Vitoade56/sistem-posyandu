@extends('layouts.app')
@section('title', 'Konsultasi Bidan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">
            {{ $isBidan ? 'Konsultasi Masuk (Mode Bidan)' : 'Daftar & Riwayat Konsultasi' }}
        </h4>
        <small class="text-muted">Layanan tanya jawab gizi balita & kesehatan ibu dengan bidan desa</small>
    </div>

    <div class="d-flex gap-2">
        {{-- Tombol ganti peran untuk memudahkan demo presentasi --}}
        @if($isBidan)
            <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary">
                Ganti ke Mode Pengguna
            </a>
        @else
            <a href="{{ route('consultations.index', ['role' => 'bidan']) }}" class="btn btn-outline-success">
                Ganti ke Mode Bidan
            </a>
            <a href="{{ route('consultations.create') }}" class="btn btn-primary">
                + Ajukan Konsultasi
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter Status Konsultasi --}}
<div class="mb-3 d-flex gap-2 flex-wrap align-items-center">
    <span class="text-muted small fw-semibold me-1">Filter Status:</span>
    <a href="{{ route('consultations.index', $isBidan ? ['role' => 'bidan'] : []) }}"
       class="btn btn-sm {{ !request('status') ? 'btn-dark' : 'btn-outline-dark' }}">
        Semua
    </a>
    <a href="{{ route('consultations.index', array_filter(['status' => 'Menunggu', 'role' => $isBidan ? 'bidan' : null])) }}"
       class="btn btn-sm {{ request('status') === 'Menunggu' ? 'btn-warning' : 'btn-outline-warning' }}">
        Menunggu
    </a>
    <a href="{{ route('consultations.index', array_filter(['status' => 'Diproses', 'role' => $isBidan ? 'bidan' : null])) }}"
       class="btn btn-sm {{ request('status') === 'Diproses' ? 'btn-primary' : 'btn-outline-primary' }}">
        Diproses
    </a>
    <a href="{{ route('consultations.index', array_filter(['status' => 'Selesai', 'role' => $isBidan ? 'bidan' : null])) }}"
       class="btn btn-sm {{ request('status') === 'Selesai' ? 'btn-success' : 'btn-outline-success' }}">
        Selesai
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Judul Konsultasi</th>
                    <th>Profil Balita</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($consultations as $item)
                    <tr>
                        <td>{{ $consultations->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal_konsultasi->format('d-m-Y') }}</td>
                        <td class="fw-semibold">{{ $item->judul_konsultasi }}</td>
                        <td>{{ $item->child->name ?? 'Umum / Ibu Hamil' }}</td>
                        <td>
                            @if($item->status === 'Menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($item->status === 'Diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('consultations.show', array_filter(['consultation' => $item->id, 'role' => $isBidan ? 'bidan' : null])) }}"
                               class="btn btn-sm {{ $isBidan ? 'btn-success' : 'btn-info text-white' }}">
                                {{ $isBidan ? 'Jawab / Detail' : 'Detail' }}
                            </a>

                            @if(!$isBidan && $item->status === 'Menunggu')
                                <a href="{{ route('consultations.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            @endif

                            <form action="{{ route('consultations.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus konsultasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data konsultasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $consultations->withQueryString()->links() }}
</div>
@endsection