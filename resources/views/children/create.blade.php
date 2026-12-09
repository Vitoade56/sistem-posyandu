@extends('layouts.app')
@section('title', 'Tambah Balita')

@section('content')
<h4 class="mb-3">Tambah Data Balita</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('children.store') }}" method="POST">
            @csrf
            @include('children._form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('children.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection