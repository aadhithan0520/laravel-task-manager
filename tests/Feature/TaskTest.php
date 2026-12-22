<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_tasks(): void
    {
        $this->get('/')->assertRedirect(route('tasks.index'));
    }

    public function test_task_list_shows_tasks_and_filters(): void
    {
        Task::create(['title' => 'Write tests', 'status' => 'pending', 'priority' => 'high']);
        Task::create(['title' => 'Ship project', 'status' => 'completed', 'priority' => 'low']);

        $this->get(route('tasks.index'))->assertOk()->assertSee('Write tests');
        $this->get(route('tasks.index', ['search' => 'Ship']))
            ->assertSee('Ship project')->assertDontSee('Write tests');
        $this->get(route('tasks.index', ['status' => 'completed']))
            ->assertSee('Ship project')->assertDontSee('Write tests');
    }

    public function test_task_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('tasks.store'), [
            'title' => 'New task',
            'description' => 'From test',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => '2027-01-10',
        ])->assertRedirect(route('tasks.index'));

        $task = Task::firstWhere('title', 'New task');
        $this->assertNotNull($task);

        $this->put(route('tasks.update', $task), [
            'title' => 'Updated task',
            'status' => 'completed',
            'priority' => 'high',
        ])->assertRedirect(route('tasks.index'));
        $this->assertSame('completed', $task->fresh()->status);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_title_is_required(): void
    {
        $this->post(route('tasks.store'), [
            'title' => '',
            'status' => 'pending',
            'priority' => 'low',
        ])->assertSessionHasErrors('title');
    }
}
