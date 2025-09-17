<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class uwu extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('_f_t_i')->insert([
            ['name' => 'Elektro'],
            ['name' => 'Informatika'],
            ['name' => 'Komputer'],
        ]);
    }
}
