<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::latest()->get();

        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_karyawan' => [
                'required',
                'string',
                'max:50',
                'unique:karyawans,kode_karyawan',
            ],
            'nama_karyawan' => [
                'required',
                'string',
                'max:255',
            ],
            'jabatan' => [
                'required',
                'string',
                'max:255',
            ],
            'no_telepon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'alamat' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        Karyawan::create($validated);

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil ditambahkan!');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'kode_karyawan' => [
                'required',
                'string',
                'max:50',
                Rule::unique('karyawans', 'kode_karyawan')
                    ->ignore($karyawan->id),
            ],
            'nama_karyawan' => [
                'required',
                'string',
                'max:255',
            ],
            'jabatan' => [
                'required',
                'string',
                'max:255',
            ],
            'no_telepon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'alamat' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $karyawan->update($validated);

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil dihapus!');
    }
}
