@extends('layouts.app')
@section('title', 'Daftar Balita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Balita</h4>
    <a href="{{ route('children.create') }}" class="btn btn-primary">+ Tambah Data</a>
</div>

{{-- Pencarian nama balita --}}
<form method="GET" action="{{ route('children.index') }}" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-6">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="Cari nama atau NIK balita...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        @if (request('search'))
            <a href="{{ route('children.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tgl Lahir</th>
                    <th>JK</th>
                    <th>BB Lahir (kg)</th>
                    <th>Ibu/Wali</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($children as $child)
                    <tr>
                        <td>{{ $children->firstItem() + $loop->index }}</td>
                        <td>{{ $child->nik }}</td>
                        <td>{{ $child->name }}</td>
                        <td>{{ $child->birth_date->format('d-m-Y') }}</td>
                        <td>{{ $child->gender }}</td>
                        <td>{{ $child->birth_weight }}</td>
                        <td>{{ $child->mother_name }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('children.show', $child) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('children.edit', $child) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('children.destroy', $child) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data {{ $child->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Data balita tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $children->links() }}
</div>
@endsection