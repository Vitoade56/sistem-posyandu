@extends('layouts.app')
@section('title', 'Tambah Pemeriksaan')
@section('content')
<h4 class="mb-3">Tambah Pemeriksaan Gizi</h4>
<form method="POST" action="{{ route('growth-records.store') }}" class="card card-body">
    @csrf
    @include('growth-records._form')
</form>
@endsection