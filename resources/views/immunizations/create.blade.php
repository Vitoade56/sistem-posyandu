
@extends('layouts.app')

@section('title', 'Tambah Imunisasi')

@section('content')
<div class="mb-3">
    <h4>Tambah Data Imunisasi</h4>
    <p class="text-muted">Masukkan informasi imunisasi balita.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('immunizations.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="child_id" class="form-label">Nama Balita</label>
                <select name="child_id" id="child_id"
                        class="form-select @error('child_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Balita --</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}"
                            @selected(old('child_id') == $child->id)>
                            {{ $child->name }} - {{ $child->nik }}
                        </option>
                    @endforeach
                </select>
                @error('child_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="vaccine_name" class="form-label">Nama Vaksin</label>
                <select name="vaccine_name" id="vaccine_name"
                        class="form-select @error('vaccine_name') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Vaksin --</option>
                    @foreach ([
                        'Hepatitis B',
                        'BCG',
                        'Polio',
                        'DPT-HB-Hib',
                        'PCV',
                        'Rotavirus',
                        'IPV',
                        'MR'
                    ] as $vaccine)
                        <option value="{{ $vaccine }}"
                            @selected(old('vaccine_name') == $vaccine)>
                            {{ $vaccine }}
                        </option>
                    @endforeach
                </select>
                @error('vaccine_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="dose_number" class="form-label">Dosis Ke-</label>
                <input type="number" name="dose_number" id="dose_number"
                       class="form-control @error('dose_number') is-invalid @enderror"
                       value="{{ old('dose_number', 1) }}"
                       min="1" max="255" required>
                @error('dose_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="scheduled_date" class="form-label">Tanggal Jadwal Imunisasi</label>
                <input type="date" name="scheduled_date" id="scheduled_date"
                       class="form-control @error('scheduled_date') is-invalid @enderror"
                       value="{{ old('scheduled_date') }}" required>
                @error('scheduled_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="given_date" class="form-label">Tanggal Pemberian (Opsional)</label>
                <input type="date" name="given_date" id="given_date"
                       class="form-control @error('given_date') is-invalid @enderror"
                       value="{{ old('given_date') }}">
                @error('given_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status Imunisasi</label>
                <select name="status" id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>
                    <option value="scheduled" @selected(old('status', 'scheduled') == 'scheduled')>
                        Terjadwal
                    </option>
                    <option value="completed" @selected(old('status') == 'completed')>
                        Selesai
                    </option>
                    <option value="missed" @selected(old('status') == 'missed')>
                        Terlewat
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Catatan (Opsional)</label>
                <textarea name="notes" id="notes" rows="3"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Masukkan catatan tambahan...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>
                <a href="{{ route('immunizations.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
