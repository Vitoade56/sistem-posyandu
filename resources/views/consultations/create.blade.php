@extends('layouts.app')
@section('title', 'Ajukan Konsultasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Form Pengajuan Konsultasi Bidan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('consultations.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Profil Balita (Opsional)</label>
                        <select name="child_id" class="form-select @error('child_id') is-invalid @enderror">
                            <option value="">-- Konsultasi Umum / Ibu Hamil --</option>
                            @foreach($children as $child)
                                <option value="{{ $child->id }}" {{ old('child_id') == $child->id ? 'selected' : '' }}>
                                    {{ $child->name }} (NIK: {{ $child->nik }})
                                </option>
                            @endforeach
                        </select>
                        @error('child_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Konsultasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_konsultasi"
                               value="{{ old('tanggal_konsultasi', date('Y-m-d')) }}"
                               class="form-control @error('tanggal_konsultasi') is-invalid @enderror" required>
                        @error('tanggal_konsultasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul / Topik Konsultasi <span class="text-danger">*</span></label>
                        <input type="text" name="judul_konsultasi" value="{{ old('judul_konsultasi') }}"
                               placeholder="Contoh: Berat badan anak stagnan 2 bulan terakhir"
                               class="form-control @error('judul_konsultasi') is-invalid @enderror" required>
                        @error('judul_konsultasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pertanyaan atau Keluhan <span class="text-danger">*</span></label>
                        <textarea name="pertanyaan" rows="4"
                                  placeholder="Jelaskan kondisi atau keluhan secara detail (minimal 10 karakter)..."
                                  class="form-control @error('pertanyaan') is-invalid @enderror" required>{{ old('pertanyaan') }}</textarea>
                        @error('pertanyaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Kirim Konsultasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection