<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users
        $users = User::all();

        // Create tasks for each user
        $users->each(function ($user) {
            Task::factory()
                ->count(5) // 5 tasks per user
                ->create([
                    'user_id' => $user->id
                ]);
        });

        // Additional specific tasks for test user
        Task::factory()->create([
            'user_id' => User::where('email', 'test@example.com')->first()->id,
            'title' => 'Important Task',
            'status' => 'in_progress'
        ]);
    }
}