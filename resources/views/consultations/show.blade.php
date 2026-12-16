@extends('layouts.app')
@section('title', 'Detail Konsultasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">

        <div class="mb-3">
            <a href="{{ route('consultations.index') }}"
               class="btn btn-outline-secondary btn-sm">
                &larr; Kembali ke Daftar
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Kartu Pertanyaan Pengguna --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">{{ $consultation->judul_konsultasi }}</h5>
                    <small class="text-muted">
                        Tanggal:
                        {{ $consultation->tanggal_konsultasi->format('d M Y') }}
                        |
                        Balita:
                        <strong>{{ $consultation->child->name ?? 'Umum / Ibu Hamil' }}</strong>
                    </small>
                </div>

                @if($consultation->status === 'Menunggu')
                    <span class="badge bg-warning text-dark fs-6">Menunggu</span>
                @elseif($consultation->status === 'Diproses')
                    <span class="badge bg-primary fs-6">Diproses</span>
                @else
                    <span class="badge bg-success fs-6">Selesai</span>
                @endif
            </div>

            <div class="card-body">
                <h6 class="text-muted small text-uppercase">
                    Pertanyaan / Keluhan Pengguna:
                </h6>
                <p class="mb-0" style="white-space: pre-line;">{{ $consultation->pertanyaan }}</p>
            </div>
        </div>

        {{-- Kartu Jawaban Bidan --}}
        <div class="card shadow-sm border-success mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">Jawaban & Rekomendasi Bidan</h6>
            </div>

            <div class="card-body">
                @if($consultation->jawaban_bidan)
                    <p class="mb-0" style="white-space: pre-line;">
                        {{ $consultation->jawaban_bidan }}
                    </p>
                @else
                    <p class="text-muted fst-italic mb-0">
                        Belum ada tanggapan dari bidan desa.
                    </p>
                @endif
            </div>
        </div>

        {{-- Form Balasan Khusus Admin dan Bidan --}}
        @if($isBidan)
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Form Tanggapan Bidan & Update Status</h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('consultations.update', $consultation) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">
                                Status Konsultasi <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select" required>
                                <option value="Menunggu"
                                    {{ $consultation->status === 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="Diproses"
                                    {{ $consultation->status === 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>
                                <option value="Selesai"
                                    {{ $consultation->status === 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Balasan / Saran Bidan <span class="text-danger">*</span>
                            </label>

                            <textarea name="jawaban_bidan"
                                      rows="4"
                                      placeholder="Tulis jawaban atau saran untuk pengguna..."
                                      class="form-control @error('jawaban_bidan') is-invalid @enderror"
                                      required>{{ old('jawaban_bidan', $consultation->jawaban_bidan) }}</textarea>

                            @error('jawaban_bidan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">
                            Simpan Balasan & Update Status
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection