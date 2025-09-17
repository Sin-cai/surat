<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class uwo extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('satuan_kerja')->insert([
            ['id' => 1, 'name' => 'Direktorat'],
            ['id' => 2, 'name' => 'Tendik']
        ]);
    }
}
