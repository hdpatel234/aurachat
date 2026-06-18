<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Message;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_search(): void
    {
        $response = $this->get(route('chat.search', ['query' => 'hello']));
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_search_messages(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // Create some messages
        $message1 = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $otherUser->id,
            'message' => 'Hello this is an awesome secret message.',
        ]);

        $message2 = Message::create([
            'sender_id' => $otherUser->id,
            'receiver_id' => $user->id,
            'message' => 'Another different content here.',
        ]);

        $response = $this->actingAs($user)->getJson(route('chat.search', ['query' => 'secret']));

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['message' => 'Hello this is an awesome secret message.'])
            ->assertJsonMissing(['message' => 'Another different content here.']);
    }

    public function test_search_filters_by_sender(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $otherUser->id,
            'message' => 'Find me sender filter test.',
        ]);

        Message::create([
            'sender_id' => $otherUser->id,
            'receiver_id' => $user->id,
            'message' => 'Find me sender filter test.',
        ]);

        $response = $this->actingAs($user)->getJson(route('chat.search', [
            'query' => 'filter',
            'sender_id' => $otherUser->id
        ]));

        $response->assertStatus(200);
        $data = $response->json('messages.data');
        $this->assertCount(1, $data);
        $this->assertEquals($otherUser->id, $data[0]['sender_id']);
    }

    public function test_search_can_find_matching_users_and_groups(): void
    {
        $user = User::factory()->create(['name' => 'SearchUserOwner']);
        $targetUser = User::factory()->create(['name' => 'SearchUserTarget']);
        $group = Group::create([
            'name' => 'SearchGroupTarget',
            'created_by' => $user->id,
        ]);
        // Attach user to group
        $group->members()->attach($user->id, ['role' => 'admin']);

        $response = $this->actingAs($user)->getJson(route('chat.search', ['query' => 'Search']));

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'SearchUserTarget'])
            ->assertJsonFragment(['name' => 'SearchGroupTarget']);
    }
}
