<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User seeder (boleh tetap)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Panggil ProductSeeder
        $this->call(ProductSeeder::class);

        User::updateOrCreate(
        ['email' => 'admin@desainloe.com'],
        [
            'name' => 'Admin DesainLoe',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ]
    );
    }
}
