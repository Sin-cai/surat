<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasukUndangan extends Model
{
    use HasFactory;

    protected $table = 'masuk_undangans';

    // Tentukan kolom yang dapat diisi (mass assignable)
    protected $fillable = [
        'nomor_surat',
        'jenis_undangan',
        'lampiran',
        'ditujukan_untuk',
        'tanggal_acara',
        'waktu_acara',
        'agenda',
        'tempat',
        'pengesah',
        'file_surat',
    ];
}
