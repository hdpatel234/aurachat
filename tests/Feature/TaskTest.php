<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Message;
use App\Models\Group;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_tasks(): void
    {
        $response = $this->get(route('chat.tasks.index', ['direct_user_id' => 1]));
        $response->assertRedirect('/login');
    }

    public function test_user_can_list_tasks_in_direct_chat(): void
    {
        $user = User::factory()->create();
        $contact = User::factory()->create();

        // Create tasks
        $task = Task::create([
            'title' => 'Task in direct chat',
            'created_by' => $user->id,
            'direct_user_id' => $contact->id,
            'status' => 'pending',
            'priority' => 'medium'
        ]);

        $response = $this->actingAs($user)->getJson(route('chat.tasks.index', [
            'direct_user_id' => $contact->id
        ]));

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['title' => 'Task in direct chat']);
    }

    public function test_user_cannot_list_group_tasks_if_not_member(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $group = Group::create([
            'name' => 'Group A',
            'created_by' => $otherUser->id
        ]);

        $response = $this->actingAs($user)->getJson(route('chat.tasks.index', [
            'group_id' => $group->id
        ]));

        $response->assertStatus(403);
    }

    public function test_user_can_create_task_from_message(): void
    {
        $user = User::factory()->create();
        $contact = User::factory()->create();
        
        $message = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $contact->id,
            'message' => 'Deploy tomorrow at noon.',
        ]);

        $response = $this->actingAs($user)->postJson(route('chat.tasks.store'), [
            'title' => 'Deploy task',
            'description' => $message->message,
            'message_id' => $message->id,
            'direct_user_id' => $contact->id,
            'priority' => 'high',
            'status' => 'pending'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['title' => 'Deploy task']);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Deploy task',
            'message_id' => $message->id,
            'direct_user_id' => $contact->id,
            'priority' => 'high'
        ]);
    }

    public function test_user_can_update_task_status(): void
    {
        $user = User::factory()->create();
        $contact = User::factory()->create();

        $task = Task::create([
            'title' => 'Old Title',
            'created_by' => $user->id,
            'direct_user_id' => $contact->id,
            'status' => 'pending',
            'priority' => 'medium'
        ]);

        $response = $this->actingAs($user)->putJson(route('chat.tasks.update', $task), [
            'status' => 'in_progress',
            'priority' => 'high'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'in_progress',
            'priority' => 'high'
        ]);
    }

    public function test_user_can_delete_task(): void
    {
        $user = User::factory()->create();
        $contact = User::factory()->create();

        $task = Task::create([
            'title' => 'Task to delete',
            'created_by' => $user->id,
            'direct_user_id' => $contact->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($user)->deleteJson(route('chat.tasks.destroy', $task));

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id
        ]);
    }
}
