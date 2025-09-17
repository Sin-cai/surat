<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ka extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('f_t_i_s')->insert([
            [
                'prodi' => 'Informatika',
                'kodepfti' => 'IF123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prodi' => 'Sistem Informasi',
                'kodepfti' => 'SI123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prodi' => 'Teknik Industri',
                'kodepfti' => 'TI123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
