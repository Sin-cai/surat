<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SatuanKerjaSeeders extends Seeder
{
    public function run()
    {
        DB::table('satuan_kerja')->insert([
            ['name' => 'DLL'],
            ['name' => 'Direktorat'],
            ['name' => 'Tendik'],
        ]);
    }
}
