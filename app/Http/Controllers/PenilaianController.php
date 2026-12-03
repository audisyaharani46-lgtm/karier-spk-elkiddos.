<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Karyawan;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenilaianController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('penilaians.kriteria')->get();
        $kriterias = Kriteria::orderBy('id')->get();

        $totalBobot = (float) $kriterias->sum('bobot');

        $bobotValid = $kriterias->isNotEmpty()
            && abs($totalBobot - 100) < 0.00001;

        return view('penilaian.index', compact(
            'karyawans',
            'kriterias',
            'totalBobot',
            'bobotValid'
        ));
    }

    public function create()
    {
        $karyawans = Karyawan::orderBy('nama_karyawan')->get();
        $kriterias = Kriteria::orderBy('id')->get();

        return view('penilaian.create', compact(
            'karyawans',
            'kriterias'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['required', 'numeric', 'min:1', 'max:5'],
        ]);

        $this->validasiKriteria($validated['nilai']);

        DB::transaction(function () use ($validated) {
            foreach ($validated['nilai'] as $kriteriaId => $nilai) {
                Penilaian::updateOrCreate(
                    [
                        'karyawan_id' => $validated['karyawan_id'],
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
        $karyawan = Karyawan::with('penilaians.kriteria')
            ->findOrFail($id);

        $kriterias = Kriteria::orderBy('id')->get();

        return view('penilaian.edit', compact(
            'karyawan',
            'kriterias'
        ));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['required', 'numeric', 'min:1', 'max:5'],
        ]);

        $karyawan = Karyawan::findOrFail($id);

        $this->validasiKriteria($validated['nilai']);

        DB::transaction(function () use ($validated, $karyawan) {
            foreach ($validated['nilai'] as $kriteriaId => $nilai) {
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

        DB::transaction(function () use ($karyawan) {
            Penilaian::where('karyawan_id', $karyawan->id)->delete();
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus!');
    }

    private function validasiKriteria(array $nilai): void
    {
        $kriteriaIds = Kriteria::pluck('id')
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        $nilaiIds = array_map('strval', array_keys($nilai));
        sort($nilaiIds);

        if (empty($kriteriaIds)) {
            throw ValidationException::withMessages([
                'nilai' => 'Belum ada kriteria penilaian. Tambahkan kriteria terlebih dahulu.',
            ]);
        }

        if ($kriteriaIds !== $nilaiIds) {
            throw ValidationException::withMessages([
                'nilai' => 'Penilaian harus mencakup seluruh kriteria yang tersedia.',
            ]);
        }
    }
}
