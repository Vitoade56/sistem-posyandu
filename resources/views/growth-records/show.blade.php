@extends('layouts.app')
@section('title', 'Detail Pemeriksaan')
@section('content')
<h4 class="mb-3">Detail Pemeriksaan</h4>
<div class="card card-body mb-3">
    <dl class="row mb-0">
        <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $record->child->name }}</dd>
        <dt class="col-sm-4">NIK</dt><dd class="col-sm-8">{{ $record->child->nik ?? '-' }}</dd>
        <dt class="col-sm-4">Jenis kelamin</dt><dd class="col-sm-8">{{ $record->child->gender_label }}</dd>
        <dt class="col-sm-4">Tanggal lahir</dt><dd class="col-sm-8">{{ $record->child->birth_date->format('d/m/Y') }}</dd>
        <dt class="col-sm-4">Tanggal pemeriksaan</dt><dd class="col-sm-8">{{ $record->examined_at->format('d/m/Y') }} (usia {{ $assessment['age_months'] }} bulan)</dd>
        <dt class="col-sm-4">Berat badan</dt><dd class="col-sm-8">{{ $record->weight }} kg</dd>
        <dt class="col-sm-4">Tinggi badan</dt><dd class="col-sm-8">{{ $record->height }} cm</dd>
        <dt class="col-sm-4">Lingkar kepala</dt><dd class="col-sm-8">{{ $record->head_circumference ? $record->head_circumference.' cm' : '-' }}</dd>
        <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $record->notes ?: '-' }}</dd>
    </dl>
</div>
<div class="card card-body mb-3">
    <h6>Interpretasi status gizi (standar antropometri)</h6>
    <p class="mb-1">BB/U: Z-score <strong>{{ $assessment['weight_z'] ?? '-' }}</strong> &rarr; {{ $assessment['weight_status'] }}</p>
    <p class="mb-0">TB/U: Z-score <strong>{{ $assessment['height_z'] ?? '-' }}</strong> &rarr; {{ $assessment['height_status'] }}</p>
</div>
<a href="{{ route('growth-records.history', $record->child) }}" class="btn btn-outline-primary">Riwayat pertumbuhan</a>
<a href="{{ route('growth-records.edit', $record) }}" class="btn btn-outline-warning">Edit</a>
<a href="{{ route('growth-records.index') }}" class="btn btn-outline-secondary">Kembali</a>
@endsection