<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Karyawan;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('penilaians.kriteria')->get();

        return view('penilaian.index', compact('karyawans'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        $kriterias = Kriteria::all();

        return view('penilaian.create', compact(
            'karyawans',
            'kriterias'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:1|max:5',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->nilai as $kriteriaId => $nilai) {
                Penilaian::updateOrCreate(
                    [
                        'karyawan_id' => $request->karyawan_id,
                        'kriteria_id' => $kriteriaId,
                    ],
                    [
                        'nilai' => $nilai,
                    ]
                );
            }
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Penilaian berhasil disimpan!');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::with('penilaians')->findOrFail($id);
        $kriterias = Kriteria::all();

        return view('penilaian.edit', compact(
            'karyawan',
            'kriterias'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:1|max:5',
        ]);

        $karyawan = Karyawan::findOrFail($id);

        DB::transaction(function () use ($request, $karyawan) {
            foreach ($request->nilai as $kriteriaId => $nilai) {
                Penilaian::updateOrCreate(
                    [
                        'karyawan_id' => $karyawan->id,
                        'kriteria_id' => $kriteriaId,
                    ],
                    [
                        'nilai' => $nilai,
                    ]
                );
            }
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Penilaian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        Penilaian::where('karyawan_id', $karyawan->id)->delete();

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus!');
    }
}
