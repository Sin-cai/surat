<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class surat extends Model
{
    use HasFactory;
    
    protected $table = 'surats';

    // The attributes that are mass assignable
    protected $fillable = [
        'fakultas',
        'nomor_surat',
        'user_id',
        'hal',
        'lampiran',
        'yth',
        'tanggal',
        'pukul_awal',
        'pukul_akhir',
        'agenda',
        'tempat',
        'instansi_pengesah',
        'signature',
        'pengesah',
        'NIP'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
