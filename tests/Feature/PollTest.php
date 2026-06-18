<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Group;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class PollTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_or_vote_on_polls(): void
    {
        // Test create poll
        $responseCreate = $this->post(route('chat.polls.store'), [
            'question' => 'What is your favorite color?',
            'options' => ['Red', 'Blue'],
            'group_id' => 1
        ]);
        $responseCreate->assertRedirect('/login');

        // Test vote on poll
        $responseVote = $this->post(route('chat.polls.vote', ['poll' => 1]), [
            'option_id' => 1
        ]);
        $responseVote->assertRedirect('/login');

        // Test clear vote
        $responseClear = $this->delete(route('chat.polls.clear-vote', ['poll' => 1]));
        $responseClear->assertRedirect('/login');
    }

    public function test_user_can_create_poll_in_group_they_belong_to(): void
    {
        $user = User::factory()->create();
        $group = Group::create([
            'name' => 'Tech Talk',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        $response = $this->actingAs($user)->postJson(route('chat.polls.store'), [
            'question' => 'Next framework version?',
            'options' => ['Laravel 12', 'Laravel 13', 'Laravel 14'],
            'expires_at' => Carbon::now()->addDays(2)->toDateTimeString(),
            'is_anonymous' => 0,
            'group_id' => $group->id
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('polls', [
            'question' => 'Next framework version?',
            'conversation_id' => $group->id,
            'created_by' => $user->id
        ]);

        $this->assertDatabaseHas('poll_options', [
            'option_text' => 'Laravel 12'
        ]);

        $this->assertDatabaseHas('messages', [
            'group_id' => $group->id,
            'sender_id' => $user->id
        ]);
    }

    public function test_user_cannot_create_poll_in_group_they_do_not_belong_to(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $group = Group::create([
            'name' => 'Secret Group',
            'created_by' => $otherUser->id
        ]);
        $group->members()->attach($otherUser->id, ['role' => 'admin']);

        $response = $this->actingAs($user)->postJson(route('chat.polls.store'), [
            'question' => 'Intruder question?',
            'options' => ['Yes', 'No'],
            'group_id' => $group->id
        ]);

        $response->assertStatus(403);
    }

    public function test_user_can_cast_and_change_vote(): void
    {
        $user = User::factory()->create();
        $group = Group::create([
            'name' => 'Project Board',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        $poll = Poll::create([
            'question' => 'Should we merge?',
            'created_by' => $user->id,
            'conversation_id' => $group->id
        ]);

        $option1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes']);
        $option2 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'No']);

        // 1. Cast first vote
        $response1 = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        $response1->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('poll.user_vote_option_id', $option1->id)
            ->assertJsonPath('poll.total_votes', 1);

        $this->assertDatabaseHas('poll_votes', [
            'poll_id' => $poll->id,
            'user_id' => $user->id,
            'option_id' => $option1->id
        ]);

        // 2. Click option 2: change vote
        $response2 = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option2->id
        ]);

        $response2->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('poll.user_vote_option_id', $option2->id)
            ->assertJsonPath('poll.total_votes', 1);

        $this->assertDatabaseHas('poll_votes', [
            'poll_id' => $poll->id,
            'user_id' => $user->id,
            'option_id' => $option2->id
        ]);
        $this->assertDatabaseMissing('poll_votes', [
            'option_id' => $option1->id
        ]);
    }

    public function test_user_can_toggle_vote_off(): void
    {
        $user = User::factory()->create();
        $group = Group::create([
            'name' => 'Project Board',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        $poll = Poll::create([
            'question' => 'Should we merge?',
            'created_by' => $user->id,
            'conversation_id' => $group->id
        ]);

        $option1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes']);

        // Vote once
        $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        // Vote on same option again (toggles off)
        $response = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('poll.user_vote_option_id', null)
            ->assertJsonPath('poll.total_votes', 0);

        $this->assertDatabaseMissing('poll_votes', [
            'poll_id' => $poll->id,
            'user_id' => $user->id
        ]);
    }

    public function test_user_can_clear_vote(): void
    {
        $user = User::factory()->create();
        $group = Group::create([
            'name' => 'Project Board',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        $poll = Poll::create([
            'question' => 'Should we merge?',
            'created_by' => $user->id,
            'conversation_id' => $group->id
        ]);

        $option1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes']);

        // Vote
        $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        // Clear vote
        $response = $this->actingAs($user)->deleteJson(route('chat.polls.clear-vote', $poll));

        $response->assertStatus(200)
            ->assertJsonPath('poll.user_vote_option_id', null)
            ->assertJsonPath('poll.total_votes', 0);

        $this->assertDatabaseMissing('poll_votes', [
            'poll_id' => $poll->id,
            'user_id' => $user->id
        ]);
    }

    public function test_cannot_vote_on_expired_poll(): void
    {
        $user = User::factory()->create();
        $group = Group::create([
            'name' => 'Project Board',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        $poll = Poll::create([
            'question' => 'Should we merge?',
            'created_by' => $user->id,
            'conversation_id' => $group->id,
            'expires_at' => Carbon::now()->subMinutes(10)
        ]);

        $option1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes']);

        $response = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'This poll has expired and is locked.');
    }

    public function test_anonymous_poll_does_not_leak_voters(): void
    {
        $user = User::factory()->create(['name' => 'Alice']);
        $group = Group::create([
            'name' => 'Public Discussion',
            'created_by' => $user->id
        ]);
        $group->members()->attach($user->id, ['role' => 'admin']);

        // Anonymous Poll
        $poll = Poll::create([
            'question' => 'Is this secret?',
            'created_by' => $user->id,
            'conversation_id' => $group->id,
            'is_anonymous' => true
        ]);

        $option1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes']);

        // Vote
        $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        // Get updated vote response or history details
        $response = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id // Toggle it back on since we cast it once. Wait, let's toggle off and vote again or just request directly.
        ]);
        // Note: the above toggled off, so let's vote on option 1 again.
        $response = $this->actingAs($user)->postJson(route('chat.polls.vote', $poll), [
            'option_id' => $option1->id
        ]);

        $response->assertStatus(200);
        
        // Assert the voters list is empty in the response options
        $responseJson = $response->json();
        $this->assertEmpty($responseJson['poll']['options'][0]['voters']);
    }
}
