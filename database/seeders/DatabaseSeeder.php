<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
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
        $this->call(StatusSeeder::class);

        User::factory(10)->create();
        Project::factory(10)->create();

        Task::factory(30)->create()->each(function ($task) {
            $users = User::inRandomOrder()->take(rand(1,3))->pluck('id');
            $task->users()->sync($users);
        });
    }
}
