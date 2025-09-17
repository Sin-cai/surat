<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawaai extends Model
{
    use HasFactory;

    protected $table = 'pegawaais';

    protected $fillable = [
        'users_id',
        'satuan__kerjas_id',
        'sub_satuan__kerjas_id',
        'f_t_i_s_id',
        'f_e_b_s_id',
    ];

    // Add relationships, for example
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function satuanKerja()
    {
        return $this->belongsTo(Satuan_Kerja::class, 'satuan_kerjas_id'); // Foreign key is satuan_kerjas_id
    }

    public function subSatuanKerja()
    {
        return $this->belongsTo(Sub_Satuan_Kerja::class, 'sub_satuan__kerjas_id'); // Foreign key is subsatuan_kerjas_id
    }

    public function fti()
    {
        return $this->belongsTo(FTI::class, 'f_t_i_s_id');
    }

    public function feb()
    {
        return $this->belongsTo(FEB::class, 'f_e_b_s_id');
    }
}
