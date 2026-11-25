<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kriteria;

class HasilController extends Controller
{
    public function index()
    {
        $data = $this->hitungSAW();

        return view('hasil.index', $data);
    }

    public function dashboard()
    {
        $data = $this->hitungSAW();

        $data['totalKaryawan'] = Karyawan::count();
        $data['totalKriteria'] = Kriteria::count();
        $data['totalRanking'] = count($data['hasil']);

        return view('dashboard', $data);
    }

    private function hitungSAW()
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $karyawans = Karyawan::with('penilaians')->get();

        $nilaiMaksimal = [];
        $nilaiMinimal = [];

        foreach ($kriterias as $kriteria) {
            $semuaNilai = $karyawans->map(function ($karyawan) use ($kriteria) {
                return $karyawan->penilaians
                    ->where('kriteria_id', $kriteria->id)
                    ->first()?->nilai;
            })->filter();

            $nilaiMaksimal[$kriteria->id] = $semuaNilai->max() ?? 0;
            $nilaiMinimal[$kriteria->id] = $semuaNilai->min() ?? 0;
        }

        $matriksNormalisasi = [];
        $hasil = [];

        foreach ($karyawans as $karyawan) {
            $barisNormalisasi = [];
            $totalPreferensi = 0;
            $lengkap = true;

            foreach ($kriterias as $kriteria) {
                $penilaian = $karyawan->penilaians
                    ->where('kriteria_id', $kriteria->id)
                    ->first();

                if (!$penilaian) {
                    $lengkap = false;
                    break;
                }

                $nilai = (float) $penilaian->nilai;

                if ($kriteria->atribut === 'benefit') {
                    $normalisasi = $nilaiMaksimal[$kriteria->id] > 0
                        ? $nilai / $nilaiMaksimal[$kriteria->id]
                        : 0;
                } else {
                    $normalisasi = $nilai > 0
                        ? $nilaiMinimal[$kriteria->id] / $nilai
                        : 0;
                }

                $bobot = (float) $kriteria->bobot / 100;

                $barisNormalisasi[$kriteria->id] = $normalisasi;
                $totalPreferensi += $normalisasi * $bobot;
            }

            if ($lengkap) {
                $matriksNormalisasi[] = [
                    'karyawan' => $karyawan,
                    'nilai' => $barisNormalisasi,
                ];

                $hasil[] = [
                    'karyawan' => $karyawan,
                    'nilai' => $totalPreferensi,
                ];
            }
        }

        usort($hasil, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return compact(
            'kriterias',
            'matriksNormalisasi',
            'hasil'
        );
    }
}
