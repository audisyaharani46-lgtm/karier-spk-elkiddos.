<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kriterias')->insert([
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Penjualan',
                'bobot' => 30,
                'atribut' => 'benefit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Absensi',
                'bobot' => 25,
                'atribut' => 'benefit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Disiplin',
                'bobot' => 20,
                'atribut' => 'benefit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Kerapihan',
                'bobot' => 10,
                'atribut' => 'benefit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Kualitas Kerja',
                'bobot' => 15,
                'atribut' => 'benefit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
