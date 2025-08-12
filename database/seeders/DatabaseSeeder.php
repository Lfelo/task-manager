<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password') // Add password for testing
        ]);

        // Create additional users if needed
        User::factory(5)->create();

        // Seed tasks for the test user
        $this->call([
            TaskSeeder::class
        ]);
    }
}