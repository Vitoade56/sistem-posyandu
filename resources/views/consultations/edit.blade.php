@extends('layouts.app')
@section('title', 'Edit Konsultasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Edit Pengajuan Konsultasi</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('consultations.update', $consultation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Pilih Profil Balita (Opsional)</label>
                        <select name="child_id" class="form-select">
                            <option value="">-- Konsultasi Umum / Ibu Hamil --</option>
                            @foreach($children as $child)
                                <option value="{{ $child->id }}" {{ old('child_id', $consultation->child_id) == $child->id ? 'selected' : '' }}>
                                    {{ $child->name }} (NIK: {{ $child->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Konsultasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_konsultasi"
                               value="{{ old('tanggal_konsultasi', $consultation->tanggal_konsultasi->format('Y-m-d')) }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul / Topik Konsultasi <span class="text-danger">*</span></label>
                        <input type="text" name="judul_konsultasi"
                               value="{{ old('judul_konsultasi', $consultation->judul_konsultasi) }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pertanyaan atau Keluhan <span class="text-danger">*</span></label>
                        <textarea name="pertanyaan" rows="4" class="form-control" required>{{ old('pertanyaan', $consultation->pertanyaan) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection