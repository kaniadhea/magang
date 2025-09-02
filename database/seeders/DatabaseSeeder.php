<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Hotspot;
use App\Models\Scene;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

User::firstOrCreate(
    ['email' => 'admin@dahana.com'],
    [
        'name' => 'Admin',
        'password' => bcrypt('password123'),
        'role' => 'admin', // <- pakai role
        'email_verified_at' => now(),
    ]
);

    }
}