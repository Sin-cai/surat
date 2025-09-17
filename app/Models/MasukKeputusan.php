<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasukKeputusan extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomor_surat',
        'judul',
        'menetapkan',
        'tempat',
        'tanggal_acara',
        'pengesah',
        'jabatan_pengesah',
        'NRP',
        'file_surat',
    ];
}
