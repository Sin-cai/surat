<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasukTugas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_surat',
        'judul',
        'Ketua_peneliti',
        'tempat',
        'tanggal_acara',
        'pengesah',
        'file_surat',
    ];
}
