<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class uwe extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('satuan__kerjas')->insert([
            ['id'=>1,'name' => 'DLL','kodelsk'=>'-'],
            ['id'=>2,'name' => 'Direktorat','kodelsk'=>'UNU/R'],
            ['id'=>3,'name' => 'Tendik','kodelsk'=>'UNU'],
        ]);
    }
}
