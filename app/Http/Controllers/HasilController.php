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
        $kriterias = Kriteria::orderBy('id')->get();

        $karyawans = Karyawan::with('penilaians')->get();

        $totalBobot = (float) $kriterias->sum('bobot');

        $bobotValid = $kriterias->isNotEmpty()
            && abs($totalBobot - 100) < 0.00001;

        $matriksNormalisasi = [];
        $hasil = [];

        if ($bobotValid) {

            // Ambil hanya karyawan dengan penilaian lengkap
            $karyawanLengkap = $karyawans->filter(function ($karyawan) use ($kriterias) {
                foreach ($kriterias as $kriteria) {
                    $penilaian = $karyawan->penilaians
                        ->firstWhere('kriteria_id', $kriteria->id);

                    if (!$penilaian) {
                        return false;
                    }
                }

                return true;
            });

            // Cari nilai maksimum dan minimum dari karyawan lengkap
            $nilaiMaksimal = [];
            $nilaiMinimal = [];

            foreach ($kriterias as $kriteria) {

                $semuaNilai = $karyawanLengkap->map(function ($karyawan) use ($kriteria) {
                    return (float) $karyawan->penilaians
                        ->firstWhere('kriteria_id', $kriteria->id)
                        ->nilai;
                });

                $nilaiMaksimal[$kriteria->id] = $semuaNilai->max() ?? 0;
                $nilaiMinimal[$kriteria->id] = $semuaNilai->min() ?? 0;
            }

            // Proses normalisasi dan perhitungan preferensi
            foreach ($karyawanLengkap as $karyawan) {

                $barisNormalisasi = [];
                $totalPreferensi = 0;

                foreach ($kriterias as $kriteria) {

                    $penilaian = $karyawan->penilaians
                        ->firstWhere('kriteria_id', $kriteria->id);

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

                $matriksNormalisasi[] = [
                    'karyawan' => $karyawan,
                    'nilai' => $barisNormalisasi,
                ];

                $hasil[] = [
                    'karyawan' => $karyawan,
                    'nilai' => $totalPreferensi,
                ];
            }

            // Urutkan ranking dari nilai tertinggi
            usort($hasil, function ($a, $b) {
                return $b['nilai'] <=> $a['nilai'];
            });
        }

        return compact(
            'kriterias',
            'matriksNormalisasi',
            'hasil',
            'totalBobot',
            'bobotValid'
        );
    }
}
