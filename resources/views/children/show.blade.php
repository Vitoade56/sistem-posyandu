@extends('layouts.app')
@section('title', 'Detail Balita')

@section('content')
<h4 class="mb-3">Detail Balita</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th style="width:200px">NIK</th><td>{{ $child->nik }}</td></tr>
            <tr><th>Nama</th><td>{{ $child->name }}</td></tr>
            <tr><th>Tanggal Lahir</th><td>{{ $child->birth_date->format('d-m-Y') }}</td></tr>
            <tr><th>Usia</th><td>{{ $child->birth_date->diffForHumans(null, true) }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $child->gender_label }}</td></tr>
            <tr><th>Berat Badan Lahir</th><td>{{ $child->birth_weight }} kg</td></tr>
            <tr><th>Alamat</th><td>{{ $child->address }}</td></tr>
            <tr><th>Nama Ibu/Wali</th><td>{{ $child->mother_name }}</td></tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('children.edit', $child) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('children.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection