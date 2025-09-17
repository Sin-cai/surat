<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ki extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('f_e_b_s')->insert([
            [
                'prodi' => 'Ekonomi Pembangunan',
                'kodepfeb' => 'EP123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prodi' => 'Manajemen',
                'kodepfeb' => 'MN123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prodi' => 'Akuntansi',
                'kodepfeb' => 'AK123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    
    }
}
