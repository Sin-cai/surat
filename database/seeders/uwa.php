<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class uwa extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('_f_e_b')->insert([
            ['name' => 'Akutansi'],
            ['name' => 'Management']
        ]);
    }
}
