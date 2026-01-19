<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed 1 Manager and 5 Users
        \App\Models\User::factory()->create(['email' => 'manager@system.com', 'role' => 'manager']);
        $users = \App\Models\User::factory(5)->create(['role' => 'user']);

        // Seed Tasks
        \App\Models\Task::factory(20)->create([
            'assigned_to' => $users->random()->id
        ]);
    }
}
