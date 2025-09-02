<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scene;
use Illuminate\Support\Carbon;

class SceneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Scene::insert([
            [
                'id' => 1,
                'title' => 'Gedung D',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624513272.jpg',
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'title' => 'Lantai 1 Gedung D',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624513329.jpg',
                'status' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'title' => 'Lantai 2 Gedung D',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624513386.jpg',
                'status' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'title' => 'Lantai 1 Gedung E',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624513478.jpg',
                'status' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'title' => 'Lantai 2 Gedung E',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624517758.jpg',
                'status' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 6,
                'title' => 'Lantai 1 Gedung F',
                'type' => 'equirectangular',
                'hfov' => 110.00,
                'yaw' => 0.00,
                'pitch' => 0.00,
                'image' => '1624520329.jpg',
                'status' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
