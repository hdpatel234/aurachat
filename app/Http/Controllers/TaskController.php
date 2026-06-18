<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Group;
use App\Models\User;
use App\Events\TaskUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for a conversation.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        
        $validator = Validator::make($request->all(), [
            'group_id' => 'required_without:direct_user_id|nullable|integer|exists:groups,id',
            'direct_user_id' => 'required_without:group_id|nullable|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $groupId = $request->input('group_id');
        $contactId = $request->input('direct_user_id');

        if ($groupId) {
            // Group Chat: Check authorization
            $group = Group::findOrFail($groupId);
            if (!$group->members->contains($userId)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $tasks = Task::where('group_id', $groupId)
                ->with(['creator', 'assignee', 'message'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Direct Chat
            $tasks = Task::whereNull('group_id')
                ->where(function ($q) use ($userId, $contactId) {
                    $q->where(function ($sq) use ($userId, $contactId) {
                        $sq->where('created_by', $userId)->where('direct_user_id', $contactId);
                    })->orWhere(function ($sq) use ($userId, $contactId) {
                        $sq->where('created_by', $contactId)->where('direct_user_id', $userId);
                    });
                })
                ->with(['creator', 'assignee', 'message'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Map formatted deadline for frontend
        $tasks->map(function ($task) {
            $task->formatted_deadline = $task->deadline ? $task->deadline->toDateString() : null;
            return $task;
        });

        return response()->json([
            'success' => true,
            'tasks' => $tasks
        ]);
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'message_id' => 'nullable|integer|exists:messages,id',
            'group_id' => 'nullable|integer|exists:groups,id',
            'direct_user_id' => 'nullable|integer|exists:users,id',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'deadline' => 'nullable|date',
            'priority' => 'nullable|string|in:low,medium,high',
            'status' => 'nullable|string|in:pending,in_progress,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $groupId = $request->input('group_id');

        if ($groupId) {
            // Check group membership
            $group = Group::findOrFail($groupId);
            if (!$group->members->contains($userId)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        }

        $task = Task::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'message_id' => $request->input('message_id'),
            'group_id' => $groupId,
            'direct_user_id' => $request->input('direct_user_id'),
            'created_by' => $userId,
            'assigned_to' => $request->input('assigned_to'),
            'deadline' => $request->input('deadline'),
            'priority' => $request->input('priority', 'medium'),
            'status' => $request->input('status', 'pending'),
        ]);

        $task->load(['creator', 'assignee']);

        // Broadcast task creation
        broadcast(new TaskUpdated($task, 'created'))->toOthers();

        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $userId = Auth::id();

        // Check authorization
        if ($task->group_id) {
            $group = Group::findOrFail($task->group_id);
            if (!$group->members->contains($userId)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } else {
            if ($task->created_by !== $userId && $task->direct_user_id !== $userId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'deadline' => 'nullable|date',
            'priority' => 'sometimes|required|string|in:low,medium,high',
            'status' => 'sometimes|required|string|in:pending,in_progress,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task->update($request->only([
            'title',
            'description',
            'assigned_to',
            'deadline',
            'priority',
            'status'
        ]));

        $task->load(['creator', 'assignee']);

        // Broadcast task update
        broadcast(new TaskUpdated($task, 'updated'))->toOthers();

        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $userId = Auth::id();

        // Check authorization
        if ($task->group_id) {
            $group = Group::findOrFail($task->group_id);
            if (!$group->members->contains($userId)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } else {
            if ($task->created_by !== $userId && $task->direct_user_id !== $userId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        }

        // Clone model reference for broadcast payload before deleting
        $deletedTask = clone $task;

        $task->delete();

        // Broadcast task deletion
        broadcast(new TaskUpdated($deletedTask, 'deleted'))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }
}
