<?php

namespace Database\Seeders;

use App\Models\Category;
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
        // Create categories
        $categories = Category::factory(5)->create();

        // Create tasks
        Task::factory(20)->create([
            'category_id' => $categories->random()->id,
        ]);

        // Create some tasks with assignees
        $users = User::all();
        if ($users->count() > 1) {
            Task::factory(10)->create([
                'assignee_id' => $users->random()->id,
            ]);
        }
    }
}
