<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'nomor_surat',
        'surat_nomor',
        'tahun',
        'judul',
        'ketua_peneliti',
        'tempat',
        'tgl_awal',
        'tgl_akhir',
        'pengesah',
        'jabatan'
    ];
}
