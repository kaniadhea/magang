<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotspot;
use Illuminate\Support\Carbon;

class HotspotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hotspot::insert([
            [
                'id' => 1,
                'type' => 'scene',
                'yaw' => 5.00,
                'pitch' => 1.50,
                'info' => 'Lantai 1 Gedung D',
                'sourceScene' => 1,
                'targetScene' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'type' => 'scene',
                'yaw' => 5.00,
                'pitch' => 2.00,
                'info' => 'Lantai 2 Gedung D',
                'sourceScene' => 2,
                'targetScene' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'type' => 'scene',
                'yaw' => -65.00,
                'pitch' => 2.00,
                'info' => 'Lantai 1 Gedung E',
                'sourceScene' => 3,
                'targetScene' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'type' => 'scene',
                'yaw' => 88.00,
                'pitch' => -2.00,
                'info' => 'Lantai 2 Gedung E',
                'sourceScene' => 1,
                'targetScene' => 5,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'type' => 'scene',
                'yaw' => -88.50,
                'pitch' => 0.00,
                'info' => 'Lantai 1 Gedung F',
                'sourceScene' => 5,
                'targetScene' => 6,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
