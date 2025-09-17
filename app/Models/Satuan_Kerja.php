<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan_Kerja extends Model
{
    use HasFactory;

    protected $table = 'satuan__kerjas';
    protected $fillable = ['name'];

    public function subSatuanKerja()
    {
        return $this->hasMany(Sub_Satuan_Kerja::class, 'satuan_kerja_id');
    }

    public function pegawaais()
{
    return $this->hasMany(Pegawaai::class, 'satuan__kerjas_id');
}


    public function users()
    {
        return $this->hasMany(User::class);
}
}
