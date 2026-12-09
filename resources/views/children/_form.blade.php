@php $c = $child ?? null; @endphp

<div class="mb-3">
    <label class="form-label">NIK</label>
    <input type="text" name="nik" value="{{ old('nik', $c?->nik) }}" maxlength="16"
           inputmode="numeric" pattern="[0-9]{16}" placeholder="16 digit angka"
           class="form-control @error('nik') is-invalid @enderror">
    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Balita</label>
    <input type="text" name="name" value="{{ old('name', $c?->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="birth_date"
               value="{{ old('birth_date', $c?->birth_date?->format('Y-m-d')) }}"
               class="form-control @error('birth_date') is-invalid @enderror">
        @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('gender', $c?->gender) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $c?->gender) === 'P')>Perempuan</option>
        </select>
        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Berat Badan Lahir (kg)</label>
    <input type="number" step="0.01" name="birth_weight"
           value="{{ old('birth_weight', $c?->birth_weight) }}"
           class="form-control @error('birth_weight') is-invalid @enderror">
    @error('birth_weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="address" rows="3"
              class="form-control @error('address') is-invalid @enderror">{{ old('address', $c?->address) }}</textarea>
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Ibu/Wali</label>
    <input type="text" name="mother_name" value="{{ old('mother_name', $c?->mother_name) }}"
           class="form-control @error('mother_name') is-invalid @enderror">
    @error('mother_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>