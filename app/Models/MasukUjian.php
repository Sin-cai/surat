<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasukUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'semester',
        'tahun_awal',
        'tahun_akhir',
        'tenang_awal',
        'tenang_akhir',
        'pelaksanaan_awal',
        'pelaksanaan_akhir',
        'tgl_pengumpulan',
        'waktu_pengumpulan',
        'batas_pengumpulan',
        'tgl_disahkan',
        'pengesah',
        'NRP',
        'file_surat',
    ];
}
