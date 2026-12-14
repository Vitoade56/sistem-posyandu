@extends('layouts.app')
@section('title', 'Riwayat Pertumbuhan')
@section('content')
<h4>Riwayat Pertumbuhan: {{ $child->name }}</h4>
<p class="text-muted">NIK {{ $child->nik ?? '-' }} &middot; {{ $child->gender_label }} &middot; lahir {{ $child->birth_date->format('d/m/Y') }}</p>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
    <div class="col-md-4"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter tanggal</button></div>
    <div class="col-md-2 d-grid"><a class="btn btn-outline-secondary" href="{{ route('growth-records.create', ['child_id' => $child->id]) }}">+ Pemeriksaan</a></div>
</form>

<div class="row mb-4">
    <div class="col-md-6"><div class="card card-body"><canvas id="weightChart"></canvas></div></div>
    <div class="col-md-6"><div class="card card-body"><canvas id="heightChart"></canvas></div></div>
</div>

<div class="table-responsive card">
<table class="table mb-0 align-middle">
    <thead><tr><th>Tanggal</th><th>Usia (bln)</th><th>BB (kg)</th><th>Perubahan BB</th><th>TB (cm)</th><th>Perubahan TB</th><th>Status gizi</th></tr></thead>
    <tbody>
    @forelse ($rows as $row)
        @php($r = $row['record'])
        <tr>
            <td><a href="{{ route('growth-records.show', $r) }}">{{ $r->examined_at->format('d/m/Y') }}</a></td>
            <td>{{ $row['age_months'] }}</td>
            <td>{{ $r->weight }}</td>
            <td>{{ is_null($row['weight_change']) ? '-' : sprintf('%+.2f', $row['weight_change']) }}</td>
            <td>{{ $r->height }}</td>
            <td>{{ is_null($row['height_change']) ? '-' : sprintf('%+.1f', $row['height_change']) }}</td>
            <td>{{ $r->nutrition_status }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pemeriksaan pada rentang ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const chart = @json($chart);
    const make = (id, label, data, color) => new Chart(document.getElementById(id), {
        type: 'line',
        data: { labels: chart.labels, datasets: [{ label, data, borderColor: color, tension: .25, fill: false }] },
        options: { responsive: true }
    });
    make('weightChart', 'Berat badan (kg)', chart.weights, '#0d6efd');
    make('heightChart', 'Tinggi badan (cm)', chart.heights, '#0d6efd');
</script>
@endpush