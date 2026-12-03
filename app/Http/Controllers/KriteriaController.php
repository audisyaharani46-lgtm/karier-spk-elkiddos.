<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();

        return view('kriteria.index', compact('kriterias'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kriteria' => ['required', 'string', 'max:255'],
            'bobot' => ['required', 'numeric', 'min:0', 'max:100'],
            'atribut' => ['required', Rule::in(['benefit', 'cost'])],
        ]);

        DB::transaction(function () use ($validated) {
            $kriterias = Kriteria::lockForUpdate()->get();

            $nomorTerbesar = 0;

            foreach ($kriterias as $item) {
                if (preg_match('/^C(\d+)$/i', $item->kode_kriteria, $matches)) {
                    $nomorTerbesar = max($nomorTerbesar, (int) $matches[1]);
                }
            }

            $validated['kode_kriteria'] = 'C' . ($nomorTerbesar + 1);

            Kriteria::create($validated);
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'nama_kriteria' => ['required', 'string', 'max:255'],
            'bobot' => ['required', 'numeric', 'min:0', 'max:100'],
            'atribut' => ['required', Rule::in(['benefit', 'cost'])],
        ]);

        $kriteria->update($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui!');
    }

    public function destroy(Kriteria $kriteria)
    {
        DB::transaction(function () use ($kriteria) {
            $kriteria->penilaians()->delete();

            $kriteria->delete();
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria dan penilaian terkait berhasil dihapus!');
    }
}
