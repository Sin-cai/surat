<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sub_satuan_Kerja extends Model
{
    use HasFactory;

    public function pegawaais()
{
    return $this->hasMany(Pegawaai::class, 'sub_satuan__kerjas_id');
}
    public function satuanKerja()
    {
        return $this->belongsTo(Satuan_Kerja::class, 'satuan__kerjas_id');
    }
}
