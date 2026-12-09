@extends('layouts.app')
@section('title', 'Edit Balita')

@section('content')
<h4 class="mb-3">Edit Data Balita</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('children.update', $child) }}" method="POST">
            @csrf
            @method('PUT')
            @include('children._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('children.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection