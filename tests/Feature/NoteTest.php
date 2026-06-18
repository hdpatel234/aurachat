<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Note;
use App\Models\NoteVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_notes(): void
    {
        $response = $this->get(route('notes.index'));
        $response->assertRedirect('/login');
    }

    public function test_user_can_create_note_and_initial_version_is_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('notes.store'), [
            'title' => 'My First Note',
            'content' => 'Some initial content',
            'visibility' => 'private'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('note.title', 'My First Note');

        $this->assertDatabaseHas('notes', [
            'title' => 'My First Note',
            'created_by' => $user->id,
            'visibility' => 'private'
        ]);

        // Verify initial version checkpoint exists
        $note = Note::first();
        $this->assertDatabaseHas('note_versions', [
            'note_id' => $note->id,
            'user_id' => $user->id,
            'title' => 'My First Note',
            'content' => 'Some initial content'
        ]);
    }

    public function test_user_can_view_own_private_note(): void
    {
        $user = User::factory()->create();
        $note = Note::create([
            'title' => 'Private Title',
            'content' => 'Private Content',
            'created_by' => $user->id,
            'visibility' => 'private'
        ]);

        $response = $this->actingAs($user)->getJson(route('notes.show', $note));

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('note.title', 'Private Title');
    }

    public function test_user_cannot_view_others_private_note_unless_collaborator(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = Note::create([
            'title' => 'Top Secret',
            'content' => 'Classified information',
            'created_by' => $creator->id,
            'visibility' => 'private'
        ]);

        // Try as non-collaborator
        $response = $this->actingAs($otherUser)->getJson(route('notes.show', $note));
        $response->assertStatus(403);

        // Add as collaborator
        $note->collaborators()->attach($otherUser->id);

        // Try again as collaborator
        $response = $this->actingAs($otherUser)->getJson(route('notes.show', $note));
        $response->assertStatus(200)
            ->assertJsonPath('note.title', 'Top Secret');
    }

    public function test_user_can_view_others_team_note(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $note = Note::create([
            'title' => 'Team Wiki Note',
            'content' => 'Welcome to Nexora',
            'created_by' => $creator->id,
            'visibility' => 'team'
        ]);

        $response = $this->actingAs($otherUser)->getJson(route('notes.show', $note));
        $response->assertStatus(200)
            ->assertJsonPath('note.title', 'Team Wiki Note');
    }

    public function test_collaborator_can_edit_note_but_stranger_cannot(): void
    {
        $creator = User::factory()->create();
        $collaborator = User::factory()->create();
        $stranger = User::factory()->create();

        $note = Note::create([
            'title' => 'Co-op Doc',
            'content' => 'Write here',
            'created_by' => $creator->id,
            'visibility' => 'private'
        ]);
        $note->collaborators()->attach($collaborator->id);

        // Stranger tries to update
        $response = $this->actingAs($stranger)->putJson(route('notes.update', $note), [
            'title' => 'Hacked title',
            'content' => 'Vandalized',
            'visibility' => 'public'
        ]);
        $response->assertStatus(403);

        // Collaborator updates
        $response = $this->actingAs($collaborator)->putJson(route('notes.update', $note), [
            'title' => 'Co-op Doc Updated',
            'content' => 'Improved text',
            'visibility' => 'private'
        ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Co-op Doc Updated',
            'content' => 'Improved text'
        ]);
    }

    public function test_only_creator_can_delete_note(): void
    {
        $creator = User::factory()->create();
        $collaborator = User::factory()->create();

        $note = Note::create([
            'title' => 'Trash Doc',
            'content' => 'Delete me',
            'created_by' => $creator->id,
            'visibility' => 'private'
        ]);
        $note->collaborators()->attach($collaborator->id);

        // Collaborator tries to delete
        $response = $this->actingAs($collaborator)->deleteJson(route('notes.destroy', $note));
        $response->assertStatus(403);

        // Creator deletes
        $response = $this->actingAs($creator)->deleteJson(route('notes.destroy', $note));
        $response->assertStatus(200);

        $this->assertDatabaseMissing('notes', [
            'id' => $note->id
        ]);
    }

    public function test_user_can_sync_collaborators(): void
    {
        $creator = User::factory()->create();
        $collab1 = User::factory()->create();
        $collab2 = User::factory()->create();

        $note = Note::create([
            'title' => 'Project Architecture',
            'created_by' => $creator->id,
            'visibility' => 'private'
        ]);

        $response = $this->actingAs($creator)->postJson(route('notes.collaborators.update', $note), [
            'collaborator_ids' => [$collab1->id, $collab2->id]
        ]);

        $response->assertStatus(200);
        $this->assertCount(2, $note->fresh()->collaborators);
    }

    public function test_editing_creates_snapshots_and_restores_cleanly(): void
    {
        $user = User::factory()->create();
        $note = Note::create([
            'title' => 'Version 1',
            'content' => 'Draft one content',
            'created_by' => $user->id,
            'visibility' => 'private'
        ]);

        // Edit note to Version 2
        $response = $this->actingAs($user)->putJson(route('notes.update', $note), [
            'title' => 'Version 2',
            'content' => 'Draft two content',
            'visibility' => 'private'
        ]);
        $response->assertStatus(200);

        // Verify Version 1 snapshot was saved in note_versions table
        $this->assertDatabaseHas('note_versions', [
            'note_id' => $note->id,
            'title' => 'Version 1',
            'content' => 'Draft one content'
        ]);

        $version1 = NoteVersion::where('note_id', $note->id)->first();

        // Restore to Version 1
        $response = $this->actingAs($user)->postJson(route('notes.versions.restore', [
            'note' => $note->id,
            'version' => $version1->id
        ]));

        $response->assertStatus(200);

        // Verify active note content is restored to Version 1
        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Version 1',
            'content' => 'Draft one content'
        ]);

        // Verify Version 2 snapshot was created as well (as an undo history point)
        $this->assertDatabaseHas('note_versions', [
            'note_id' => $note->id,
            'title' => 'Version 2',
            'content' => 'Draft two content'
        ]);
    }
}
