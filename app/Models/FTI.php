<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FTI extends Model
{
    use HasFactory;
    public function pegawaais()
    {
        return $this->hasMany(Pegawaai::class, 'f_t_i_s_id');
    }
        public function subsatuanKerja()
        {
            return $this->belongsTo(sub_Satuan_Kerja::class, 'sub_Satuan__kerjas_id');
        }
}
