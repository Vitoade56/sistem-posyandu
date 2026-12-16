@extends('layouts.app')
@section('title', 'Dashboard Utama')
@section('content')
<h4 class="mb-1">Dashboard Posyandu</h4>
<p class="text-muted">Ringkasan seluruh modul aplikasi.</p>

<div class="row g-3 mb-4">
    @foreach ($modules as $m)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">{{ $m['title'] }}</div>
                    <div class="fs-2 fw-semibold">{{ is_null($m['count']) ? '-' : $m['count'] }}</div>
                    <div class="small text-muted mb-3">{{ $m['desc'] }}</div>
                    @if ($m['route'] && Route::has($m['route']))
                        <a href="{{ route($m['route']) }}" class="btn btn-sm btn-primary">Buka modul</a>
                    @else
                        <span class="badge text-bg-secondary">Belum tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header fw-semibold">Pemeriksaan gizi terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Tanggal</th><th>Nama</th><th>NIK</th><th>BB (kg)</th><th>TB (cm)</th><th>Status gizi</th></tr></thead>
            <tbody>
            @forelse ($latest as $r)
                <tr>
                    <td>{{ $r->examined_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('growth-records.history', $r->child) }}">{{ $r->child->name }}</a></td>
                    <td>{{ $r->child->nik }}</td>
                    <td>{{ $r->weight }}</td>
                    <td>{{ $r->height }}</td>
                    <td>{{ $r->nutrition_status }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pemeriksaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection