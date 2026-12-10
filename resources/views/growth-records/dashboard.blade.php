@extends('layouts.app')
@section('title', 'Dashboard Gizi')
@section('content')
<h4 class="mb-3">Dashboard Monitoring Gizi</h4>
<div class="row mb-4">
    <div class="col-md-6"><div class="card card-body"><div class="text-muted">Jumlah balita</div><div class="fs-2">{{ $totalChildren }}</div></div></div>
    <div class="col-md-6"><div class="card card-body"><div class="text-muted">Total pemeriksaan</div><div class="fs-2">{{ $totalRecords }}</div></div></div>
</div>
<div class="row">
    <div class="col-md-6 mb-3"><div class="card card-body">
        <h6>Status gizi terakhir per balita</h6>
        <canvas id="statusChart"></canvas>
    </div></div>
    <div class="col-md-6 mb-3"><div class="card card-body">
        <h6>Pemeriksaan terbaru</h6>
        <ul class="list-group list-group-flush">
        @forelse ($latest as $r)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $r->child->name }} <small class="text-muted">({{ $r->child->nik }})</small></span>
                <span>{{ $r->examined_at->format('d/m/Y') }} &middot; {{ $r->nutrition_status }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada data.</li>
        @endforelse
        </ul>
    </div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const data = @json($statusCounts);
    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: { labels: Object.keys(data), datasets: [{ label: 'Jumlah balita', data: Object.values(data), backgroundColor: '#0d6efd' }] },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endpush