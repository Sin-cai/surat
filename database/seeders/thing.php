<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Things;

class thing extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Things::insert([
            [
                'things_type' => 'Temperature Sensor',
                'status' => 1,
                'value1' => 22,5,
                'value2' => 12,4,
                'devices_id' => 1, // Asumsi device_id ini terhubung ke device pertama
            ],
            [
                'things_type' => 'Humidity Sensor',
                'status' => 1,
                'value1' => 12,
                'value2' => 11,1,
                'devices_id' => 2, // Asumsi device_id ini terhubung ke device kedua
            ],
            [
                'things_type' => 'Pressure Sensor',
                'status' => 1,
                'value1' => 69,
                'value2' => 777,
                'devices_id' => 3, // Asumsi device_id ini terhubung ke device ketiga
            ]
        ]);
    }
}
