@php($r = $record ?? null)
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="mb-3">
    <label class="form-label">Balita</label>
    <select name="child_id" class="form-select" required>
        <option value="">-- Pilih balita (nama - NIK) --</option>
        @foreach ($children as $c)
            <option value="{{ $c->id }}" @selected(old('child_id', $r->child_id ?? ($selectedChild ?? null)) == $c->id)>
                {{ $c->name }} - NIK {{ $c->nik ?? '-' }}
            </option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal pemeriksaan</label>
        <input type="date" name="examined_at" class="form-control" max="{{ now()->toDateString() }}"
               value="{{ old('examined_at', optional($r?->examined_at)->toDateString()) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Berat badan (kg)</label>
        <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight', $r->weight ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tinggi badan (cm)</label>
        <input type="number" step="0.1" name="height" class="form-control" value="{{ old('height', $r->height ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Lingkar kepala (cm) <small class="text-muted">opsional</small></label>
        <input type="number" step="0.1" name="head_circumference" class="form-control" value="{{ old('head_circumference', $r->head_circumference ?? '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Catatan pemeriksaan</label>
    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $r->notes ?? '') }}</textarea>
</div>
<p class="text-muted small">Status gizi dihitung otomatis dari usia, jenis kelamin, berat, dan tinggi badan.</p>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('growth-records.index') }}" class="btn btn-outline-secondary">Batal</a>