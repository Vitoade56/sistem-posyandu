@extends('layouts.app')
@section('title', 'Daftar Pemeriksaan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Daftar Pemeriksaan Gizi</h4>
    <a href="{{ route('growth-records.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input name="search" class="form-control" placeholder="Cari nama / NIK" value="{{ request('search') }}"></div>
    <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
    <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="table-responsive card">
<table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Tanggal</th><th>Nama</th><th>NIK</th><th>BB (kg)</th><th>TB (cm)</th><th>Status gizi</th><th></th></tr></thead>
    <tbody>
    @forelse ($records as $r)
        <tr>
            <td>{{ $r->examined_at->format('d/m/Y') }}</td>
            <td>{{ $r->child->name }}</td>
            <td>{{ $r->child->nik }}</td>
            <td>{{ $r->weight }}</td>
            <td>{{ $r->height }}</td>
            <td>{{ $r->nutrition_status }}</td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('growth-records.show', $r) }}">Detail</a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('growth-records.history', $r->child) }}">Riwayat</a>
                <a class="btn btn-sm btn-outline-warning" href="{{ route('growth-records.edit', $r) }}">Edit</a>
                <form class="d-inline" method="POST" action="{{ route('growth-records.destroy', $r) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $records->links() }}</div>
@endsection