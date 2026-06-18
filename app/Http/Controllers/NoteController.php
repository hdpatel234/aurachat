<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteVersion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller
{
    /**
     * Display a listing of the notes.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Retrieve other users in the workspace for collaboration options
        $users = User::where('id', '!=', $userId)->orderBy('name')->get();

        // Main notes queries based on visibility and collaborator permissions
        // 1. My Notes
        $myNotes = Note::where('created_by', $userId)
            ->with(['creator', 'collaborators'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // 2. Shared with me (Private notes where user is an explicit collaborator)
        $sharedNotes = Note::where('created_by', '!=', $userId)
            ->where('visibility', 'private')
            ->whereHas('collaborators', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['creator', 'collaborators'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // 3. Team Notes (Visibility is team or public)
        $teamNotes = Note::where('visibility', 'in', ['team', 'public'])
            ->where('created_by', '!=', $userId)
            ->with(['creator', 'collaborators'])
            ->orderBy('updated_at', 'desc')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'myNotes' => $myNotes,
                'sharedNotes' => $sharedNotes,
                'teamNotes' => $teamNotes,
            ]);
        }

        return view('notes.index', [
            'users' => $users,
            'myNotes' => $myNotes,
            'sharedNotes' => $sharedNotes,
            'teamNotes' => $teamNotes,
        ]);
    }

    /**
     * Store a newly created note in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'visibility' => 'required|string|in:private,team,public',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $note = Note::create([
            'created_by' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'visibility' => $request->visibility,
        ]);

        // Save an initial version snapshot
        NoteVersion::create([
            'note_id' => $note->id,
            'user_id' => Auth::id(),
            'title' => $note->title,
            'content' => $note->content,
            'created_at' => now(),
        ]);

        $note->load(['creator', 'collaborators', 'versions.user']);

        return response()->json([
            'success' => true,
            'message' => 'Note created successfully',
            'note' => $note
        ], 201);
    }

    /**
     * Display the specified note.
     */
    public function show(Note $note)
    {
        $userId = Auth::id();

        // Access check
        if ($note->created_by !== $userId && $note->visibility === 'private' && !$note->collaborators->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $note->load(['creator', 'collaborators', 'versions.user']);

        return response()->json([
            'success' => true,
            'note' => $note
        ]);
    }

    /**
     * Update the specified note in storage.
     */
    public function update(Request $request, Note $note)
    {
        $userId = Auth::id();

        // Edit check (creator or collaborators only)
        if ($note->created_by !== $userId && !$note->collaborators->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to edit this note'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'visibility' => 'required|string|in:private,team,public',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Create a version snapshot of the note BEFORE the update is applied,
        // but only if there are actual changes to avoid redundant snapshots.
        if ($note->title !== $request->title || $note->content !== $request->content) {
            NoteVersion::create([
                'note_id' => $note->id,
                'user_id' => $userId,
                'title' => $note->title,
                'content' => $note->content,
                'created_at' => now(),
            ]);
        }

        $note->update([
            'title' => $request->title,
            'content' => $request->content,
            'visibility' => $request->visibility,
        ]);

        $note->load(['creator', 'collaborators', 'versions.user']);

        return response()->json([
            'success' => true,
            'message' => 'Note updated successfully',
            'note' => $note
        ]);
    }

    /**
     * Remove the specified note from storage.
     */
    public function destroy(Note $note)
    {
        // Deletion: Restrict deleting notes solely to the note creator.
        if ($note->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Only the creator can delete this note'
            ], 403);
        }

        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Note deleted successfully'
        ]);
    }

    /**
     * Update collaborators for the note.
     */
    public function updateCollaborators(Request $request, Note $note)
    {
        $userId = Auth::id();

        // Check edit permission
        if ($note->created_by !== $userId && !$note->collaborators->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'collaborator_ids' => 'nullable|array',
            'collaborator_ids.*' => 'integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $collaboratorIds = $request->input('collaborator_ids', []);

        // Sync collaborators (excluding the creator themselves to be safe)
        $collaboratorIds = array_diff($collaboratorIds, [$note->created_by]);
        
        $note->collaborators()->sync($collaboratorIds);

        $note->load('collaborators');

        return response()->json([
            'success' => true,
            'message' => 'Collaborators updated successfully',
            'collaborators' => $note->collaborators
        ]);
    }

    /**
     * Restore the note to a specific version.
     */
    public function restoreVersion(Note $note, NoteVersion $version)
    {
        $userId = Auth::id();

        // Check edit permission
        if ($note->created_by !== $userId && !$note->collaborators->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Verify the version belongs to this note
        if ($version->note_id !== $note->id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid version mapping'
            ], 422);
        }

        // Snapshot the current state before restoring, so user can roll back if needed
        NoteVersion::create([
            'note_id' => $note->id,
            'user_id' => $userId,
            'title' => $note->title,
            'content' => $note->content,
            'created_at' => now(),
        ]);

        // Restore content
        $note->update([
            'title' => $version->title,
            'content' => $version->content,
        ]);

        $note->load(['creator', 'collaborators', 'versions.user']);

        return response()->json([
            'success' => true,
            'message' => 'Note version restored successfully',
            'note' => $note
        ]);
    }
}
