<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeterangan extends Model
{
    use HasFactory;

    // Nama tabel (opsional, kalau Laravel sudah auto deteksi)
    protected $table = 'surat_keterangan';

    // Field yang bisa diisi (mass assignment)
    protected $fillable = [
        'no_surat',
        'nama_pasien',
        'umur',
        'pekerjaan',
        'alamat',
        'isi_surat',
        'tanggal',
    ];
}
