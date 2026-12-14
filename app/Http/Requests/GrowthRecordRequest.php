<?php

namespace App\Http\Requests;

use App\Models\Child;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrowthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'child_id' => ['required', 'exists:children,id'],
            'examined_at' => [
                'required',
                'date',
                'before_or_equal:today',
                // tanggal pemeriksaan tidak boleh sebelum tanggal lahir balita
                function ($attribute, $value, $fail) {
                    $child = Child::find($this->input('child_id'));
                    if ($child && Carbon::parse($value)->lt($child->birth_date)) {
                        $fail('Tanggal pemeriksaan tidak boleh sebelum tanggal lahir balita.');
                    }
                },
                // satu balita hanya satu pemeriksaan per tanggal
                function ($attribute, $value, $fail) {
                    $query = \App\Models\GrowthRecord::where('child_id', $this->input('child_id'))
                        ->whereDate('examined_at', $value);
                    $current = $this->route('growth_record');
                    if ($current) {
                        $query->where('id', '!=', is_object($current) ? $current->getKey() : $current);
                    }
                    if ($query->exists()) {
                        $fail('Balita ini sudah punya data pemeriksaan pada tanggal tersebut.');
                    }
                },
            ],
            'weight' => ['required', 'numeric', 'min:0.5', 'max:40'],
            'height' => ['required', 'numeric', 'min:20', 'max:150'],
            'head_circumference' => ['nullable', 'numeric', 'min:20', 'max:70'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'child_id.required' => 'Pilih balita terlebih dahulu.',
            'examined_at.required' => 'Tanggal pemeriksaan wajib diisi.',
            'examined_at.before_or_equal' => 'Tanggal pemeriksaan tidak boleh di masa depan.',
            'examined_at.unique' => 'Balita ini sudah punya data pemeriksaan pada tanggal tersebut.',
            'weight.required' => 'Berat badan wajib diisi.',
            'weight.numeric' => 'Berat badan harus berupa angka (kg).',
            'weight.min' => 'Berat badan minimal 0,5 kg.',
            'weight.max' => 'Berat badan maksimal 40 kg.',
            'height.required' => 'Tinggi badan wajib diisi.',
            'height.numeric' => 'Tinggi badan harus berupa angka (cm).',
            'height.min' => 'Tinggi badan minimal 20 cm.',
            'height.max' => 'Tinggi badan maksimal 150 cm.',
            'head_circumference.numeric' => 'Lingkar kepala harus berupa angka (cm).',
        ];
    }
}