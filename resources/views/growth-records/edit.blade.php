@extends('layouts.app')
@section('title', 'Edit Pemeriksaan')
@section('content')
<h4 class="mb-3">Edit Pemeriksaan Gizi</h4>
<form method="POST" action="{{ route('growth-records.update', $record) }}" class="card card-body">
    @csrf @method('PUT')
    @include('growth-records._form')
</form>
@endsection