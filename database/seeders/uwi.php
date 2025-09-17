<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Surat;
use Illuminate\Support\Carbon;

class uwi extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('sub_satuan__kerjas')->insert([
            ['name' => 'Sub Bagian 1', 'satuan__kerjas_id' => 1, 'kodesslk'=>'FTI'], // Relasi dengan satuan_kerja_id 1
            ['name' => 'Sub Bagian 2', 'satuan__kerjas_id' => 1, 'kodesslk'=>'FTI'],
            ['name' => 'Sub Bagian 3', 'satuan__kerjas_id' => 1, 'kodesslk'=>'FTI'],
            ['name' => 'Sub Bagian A', 'satuan__kerjas_id' => 2, 'kodesslk'=>'FTI'], // Relasi dengan satuan_kerja_id 2
            ['name' => 'Sub Bagian B', 'satuan__kerjas_id' => 2, 'kodesslk'=>'FTI'],
            ['name' => 'FTI', 'satuan__kerjas_id' => 3, 'kodesslk'=>'FTI'], // Relasi dengan satuan_kerja_id 3
            ['name' => 'FEB', 'satuan__kerjas_id' => 3, 'kodesslk'=>'FTI'],
            ['name' => 'Sub Bagian Z', 'satuan__kerjas_id' => 3, 'kodesslk'=>'FTI'],

        ]);
    }
}

