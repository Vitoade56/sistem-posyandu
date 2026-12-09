<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChildController extends Controller
{
    // Aturan validasi dipakai bersama oleh store() dan update()
    private function rules(?Child $child = null): array
    {
        return [
            'nik'          => ['required', 'digits:16', Rule::unique('children', 'nik')->ignore($child?->id)],
            'name'         => 'required|string|max:255',
            'birth_date'   => 'required|date|before_or_equal:today',
            'gender'       => 'required|in:L,P',
            'birth_weight' => 'required|numeric|min:0.5|max:9.99',
            'address'      => 'required|string',
            'mother_name'  => 'required|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'required'                => ':attribute wajib diisi.',
            'string'                  => ':attribute harus berupa teks.',
            'max'                     => ':attribute terlalu panjang/besar.',
            'min'                     => ':attribute terlalu kecil.',
            'numeric'                 => ':attribute harus berupa angka.',
            'date'                    => ':attribute harus berupa tanggal yang valid.',
            'digits'                  => ':attribute harus terdiri dari :digits digit angka.',
            'nik.unique'              => 'NIK sudah terdaftar.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'gender.in'               => 'Jenis kelamin harus L atau P.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nik'          => 'NIK',
            'name'         => 'Nama balita',
            'birth_date'   => 'Tanggal lahir',
            'gender'       => 'Jenis kelamin',
            'birth_weight' => 'Berat badan lahir',
            'address'      => 'Alamat',
            'mother_name'  => 'Nama ibu/wali',
        ];
    }

    // Daftar + pencarian + pagination
    public function index(Request $request)
    {
        $children = Child::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('children.index', compact('children'));
    }

    public function create()
    {
        return view('children.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        Child::create($data);

        return redirect()->route('children.index')
            ->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function show(Child $child)
    {
        return view('children.show', compact('child'));
    }

    public function edit(Child $child)
    {
        return view('children.edit', compact('child'));
    }

    public function update(Request $request, Child $child)
    {
        $data = $request->validate($this->rules($child), $this->messages(), $this->attributes());

        $child->update($data);

        return redirect()->route('children.index')
            ->with('success', 'Data balita berhasil diperbarui.');
    }

    public function destroy(Child $child)
    {
        $child->delete();

        return redirect()->route('children.index')
            ->with('success', 'Data balita berhasil dihapus.');
    }
}