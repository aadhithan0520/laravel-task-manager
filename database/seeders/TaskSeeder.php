<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Seed sample tasks so the app has data on first run.
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Build Laravel Task Manager',
                'description' => 'CRUD with search, status filter, validation, Blade, Bootstrap and jQuery.',
                'status' => 'completed',
                'priority' => 'high',
                'due_date' => now()->subDays(2)->toDateString(),
            ],
            [
                'title' => 'Prepare for Laravel interview',
                'description' => 'Revise MVC, routing, Eloquent, migrations and form validation.',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(3)->toDateString(),
            ],
            [
                'title' => 'Update portfolio projects section',
                'description' => 'Add project cards with GitHub links and tech tags.',
                'status' => 'pending',
                'priority' => 'medium',
                'due_date' => now()->addDays(5)->toDateString(),
            ],
            [
                'title' => 'Practice MySQL queries',
                'description' => 'Joins, grouping and indexing basics.',
                'status' => 'pending',
                'priority' => 'low',
                'due_date' => now()->addWeek()->toDateString(),
            ],
        ];

        foreach ($tasks as $task) {
            Task::updateOrCreate(['title' => $task['title']], $task);
        }
    }
}
