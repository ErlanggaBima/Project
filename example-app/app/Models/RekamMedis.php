<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $fillable = [
        'no_rekam_medis',
        'nama_pasien',
        'umur',
        'tanggal_kunjungan',
        'diagnosis',
    ];
}