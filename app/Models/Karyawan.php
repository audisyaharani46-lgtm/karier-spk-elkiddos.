<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'kode_karyawan',
        'nama_karyawan',
        'jabatan',
        'no_telepon',
        'alamat',
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}
