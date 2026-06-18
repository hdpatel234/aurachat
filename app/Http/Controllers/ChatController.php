<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatService;
use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Events\MessageSeen;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use App\Services\NotificationServiceInterface;

class ChatController extends Controller
{
    protected ChatService $chatService;
    protected NotificationServiceInterface $notificationService;

    public function __construct(ChatService $chatService, NotificationServiceInterface $notificationService)
    {
        $this->chatService = $chatService;
        $this->notificationService = $notificationService;
    }

    /**
     * Retrieve chat history and mark messages as read.
     */
    public function openChat($contactId)
    {
        $userId = Auth::id();
        $contact = User::with('status')->findOrFail($contactId);

        // Fetch chat history
        $messages = $this->chatService->getChatHistory($userId, $contactId);

        // Mark messages from this contact to the logged in user as read/seen
        $updated = $this->chatService->markAsRead($userId, $contactId);

        if ($updated > 0) {
            // Broadcast MessageSeen event to the contact
            broadcast(new MessageSeen($userId, $contactId))->toOthers();
        }

        $user = Auth::user();
        $isBlocked = $user->hasBlocked($contactId);
        $isBlockedBy = $user->isBlockedBy($contactId);
        $isMuted = $user->hasMuted($contactId);

        $pendingTasksCount = \App\Models\Task::whereNull('group_id')
            ->where(function ($q) use ($userId, $contactId) {
                $q->where(function ($sq) use ($userId, $contactId) {
                    $sq->where('created_by', $userId)->where('direct_user_id', $contactId);
                })->orWhere(function ($sq) use ($userId, $contactId) {
                    $sq->where('created_by', $contactId)->where('direct_user_id', $userId);
                });
            })
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();

        // Render the chat messages view and return it as HTML along with user status
        $messagesHtml = view('chat.partials.messages', compact('messages', 'contact'))->render();
        $headerHtml = view('chat.partials.header', compact('contact', 'pendingTasksCount'))->render();

        return response()->json([
            'success' => true,
            'messages_html' => $messagesHtml,
            'header_html' => $headerHtml,
            'pending_tasks_count' => $pendingTasksCount,
            'contact' => [
                'id' => $contact->id,
                'name' => $contact->name,
                'is_online' => $contact->status?->is_online ?? false,
                'last_seen' => $contact->status?->last_seen ? $contact->status->last_seen->diffForHumans() : 'Never',
                'is_blocked' => $isBlocked,
                'is_blocked_by' => $isBlockedBy,
                'is_muted' => $isMuted,
            ]
        ]);
    }

    /**
     * Send a new message.
     */
    public function sendMessage(Request $request, $contactId)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required_without:attachment|required_without:attachment_id|nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,png,pdf,webm,mp3,wav,ogg,m4a,mp4|max:5120', // Max 5MB for voice notes
            'attachment_id' => 'nullable|integer|exists:' . (new \App\Models\Attachment())->getTable() . ',id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $senderId = Auth::id();
        $sender = Auth::user();

        // Check if either sender has blocked receiver or receiver has blocked sender
        if ($sender->hasBlocked($contactId) || $sender->isBlockedBy($contactId)) {
            return response()->json([
                'success' => false,
                'message' => 'Message sending blocked. You have blocked this contact or they have blocked you.'
            ], 403);
        }
        
        // Save message using service
        $message = $this->chatService->sendMessage(
            $senderId,
            $contactId,
            $request->input('message'),
            $request->file('attachment'),
            $request->input('attachment_id')
        );

        $message->load(['sender', 'attachmentRelation']);

        // Send notification (dispatch event via active driver: DB/Echo or Kafka)
        $this->notificationService->send($message);

        // Render single message HTML for sender to append
        $messageHtml = view('chat.partials.single-message', ['message' => $message, 'isSender' => true])->render();

        return response()->json([
            'success' => true,
            'message' => $message,
            'message_html' => $messageHtml,
        ]);
    }

    /**
     * Upload an attachment and save its metadata.
     */
    public function uploadAttachment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,zip,mp4,webm,mov,avi,mkv|max:20480',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $file = $request->file('file');
        $datePath = now()->format('Y/m/d');
        $fileName = $file->getClientOriginalName();
        $storedPath = $file->storeAs("attachments/{$datePath}", uniqid() . '_' . $fileName, 'public');

        $attachment = \App\Models\Attachment::create([
            'file_name' => $fileName,
            'file_path' => $storedPath,
            'file_size' => $file->getSize(),
            'file_type' => $file->getClientMimeType(),
        ]);

        return response()->json([
            'success' => true,
            'attachment' => $attachment,
        ]);
    }

    /**
     * Broadcast user typing indicator status.
     */
    public function sendTyping(Request $request, $contactId)
    {
        $senderId = Auth::id();
        $senderName = Auth::user()->name;
        $isTyping = (bool) $request->input('is_typing', false);

        broadcast(new UserTyping($senderId, $senderName, $contactId, $isTyping))->toOthers();

        return response()->json(['success' => true]);
    }

    /**
     * Broadcast group user typing indicator status.
     */
    public function sendGroupTyping(Request $request, $groupId)
    {
        $senderId = Auth::id();
        $senderName = Auth::user()->name;
        $isTyping = (bool) $request->input('is_typing', false);

        $group = Group::findOrFail($groupId);

        // Verify that the user is actually a member of the group
        if (!$group->members->contains($senderId)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Get other group members
        $members = $group->members()->where('users.id', '!=', $senderId)->get();

        foreach ($members as $member) {
            broadcast(new UserTyping($senderId, $senderName, $member->id, $isTyping, $groupId))->toOthers();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Mark messages as seen manually.
     */
    public function markAsSeen($contactId)
    {
        $userId = Auth::id();
        $updated = $this->chatService->markAsRead($userId, $contactId);

        if ($updated > 0) {
            broadcast(new MessageSeen($userId, $contactId))->toOthers();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Retrieve group chat history and mark messages as read.
     */
    public function openGroupChat($groupId)
    {
        $userId = Auth::id();
        $group = Group::with('members')->findOrFail($groupId);

        // Verify that the user is actually a member of the group
        if (!$group->members->contains($userId)) {
            abort(403, 'Unauthorized group access.');
        }

        // Fetch group chat history
        $messages = $this->chatService->getGroupChatHistory($groupId);

        // Mark group messages as read/seen for the user
        $this->chatService->markGroupAsRead($userId, $groupId);

        $pendingTasksCount = \App\Models\Task::where('group_id', $groupId)
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();

        // Render the chat messages view and return it as HTML
        $messagesHtml = view('chat.partials.messages', [
            'messages' => $messages, 
            'contact' => $group, 
            'isGroup' => true
        ])->render();

        $headerHtml = view('chat.partials.header', [
            'contact' => $group, 
            'isGroup' => true,
            'pendingTasksCount' => $pendingTasksCount
        ])->render();

        return response()->json([
            'success' => true,
            'messages_html' => $messagesHtml,
            'header_html' => $headerHtml,
            'pending_tasks_count' => $pendingTasksCount,
            'contact' => [
                'id' => $group->id,
                'name' => $group->name,
                'is_online' => false,
                'last_seen' => '',
                'is_group' => true
            ]
        ]);
    }

    /**
     * Send a new message to a group.
     */
    public function sendGroupMessage(Request $request, $groupId)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required_without:attachment|required_without:attachment_id|nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,png,pdf,webm,mp3,wav,ogg,m4a,mp4|max:5120', // Max 5MB for voice notes
            'attachment_id' => 'nullable|integer|exists:' . (new \App\Models\Attachment())->getTable() . ',id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $senderId = Auth::id();
        
        // Save message using service
        $message = $this->chatService->sendGroupMessage(
            $senderId,
            $groupId,
            $request->input('message'),
            $request->file('attachment'),
            $request->input('attachment_id')
        );

        $message->load(['sender', 'group', 'attachmentRelation']);

        // Send notifications (dispatch events to all group members)
        $this->notificationService->send($message);

        // Render single message HTML for sender to append
        $messageHtml = view('chat.partials.single-message', [
            'message' => $message, 
            'isSender' => true, 
            'isGroup' => true
        ])->render();

        return response()->json([
            'success' => true,
            'message' => $message,
            'message_html' => $messageHtml,
        ]);
    }

    /**
     * Create a new chat group.
     */
    public function createGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|min:3',
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $creatorId = Auth::id();
        $groupName = $request->input('name');
        $memberIds = $request->input('member_ids');

        $group = $this->chatService->createGroup($groupName, $memberIds, $creatorId);

        return response()->json([
            'success' => true,
            'group' => [
                'id' => $group->id,
                'name' => $group->name,
            ]
        ]);
    }

    /**
     * Mark group messages as read manually.
     */
    public function markGroupSeen($groupId)
    {
        $userId = Auth::id();
        $this->chatService->markGroupAsRead($userId, $groupId);
        return response()->json(['success' => true]);
    }

    /**
     * Mark a message as delivered.
     */
    public function markMessageDelivered($messageId)
    {
        $message = Message::findOrFail($messageId);
        
        // Ensure recipient is the one calling this
        if ($message->receiver_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if (!$message->is_delivered && !$message->is_seen && !$message->is_read) {
            $message->update([
                'is_delivered' => true,
                'status' => 'delivered'
            ]);
            
            // Broadcast delivery event back to sender
            broadcast(new \App\Events\MessageDelivered(Auth::id(), $message->sender_id, $message->id))->toOthers();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Edit an existing message.
     */
    public function editMessage(Request $request, $messageId)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $message = Message::findOrFail($messageId);

        // Only sender can edit their own message
        if ($message->sender_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $linkMetadata = $this->chatService->getLinkMetadataForText($request->input('message'));
        $message->update([
            'message' => $request->input('message'),
            'is_edited' => true,
            'link_metadata' => $linkMetadata,
        ]);

        // Broadcast to receiver(s)
        if ($message->group_id) {
            $group = $message->group ?? $message->load('group')->group;
            if ($group) {
                $members = $group->members()->where('users.id', '!=', Auth::id())->get();
                foreach ($members as $member) {
                    broadcast(new \App\Events\MessageEdited($message->id, $message->message, $member->id, $message->link_metadata))->toOthers();
                }
            }
        } else {
            broadcast(new \App\Events\MessageEdited($message->id, $message->message, $message->receiver_id, $message->link_metadata))->toOthers();
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Delete a message for everyone.
     */
    public function deleteMessage($messageId)
    {
        $message = Message::findOrFail($messageId);

        // Only sender can delete their own message
        if ($message->sender_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Broadcast removal event to receiver(s) before deleting from DB
        if ($message->group_id) {
            $group = $message->group ?? $message->load('group')->group;
            if ($group) {
                $members = $group->members()->where('users.id', '!=', Auth::id())->get();
                foreach ($members as $member) {
                    broadcast(new \App\Events\MessageDeleted($message->id, $member->id))->toOthers();
                }
            }
        } else {
            broadcast(new \App\Events\MessageDeleted($message->id, $message->receiver_id))->toOthers();
        }

        // Remove attachment from disk if it exists
        if ($message->attachment) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($message->attachment);
        }

        // Remove from database
        $message->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Get details of a group chat.
     */
    public function getGroupDetails(Group $group)
    {
        $userId = Auth::id();
        $isMember = $group->members()->where('users.id', $userId)->exists();
        if (!$isMember) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $members = $group->members()->with('status')->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'avatar_url' => $user->avatar_url,
                'role' => $user->pivot->role,
                'is_online' => $user->status?->is_online ?? false,
            ];
        });

        return response()->json([
            'success' => true,
            'group' => [
                'id' => $group->id,
                'name' => $group->name,
                'description' => $group->description,
                'created_by' => $group->created_by
            ],
            'members' => $members
        ]);
    }

    /**
     * Update details of a group chat.
     */
    public function updateGroupDetails(Request $request, Group $group)
    {
        $userId = Auth::id();
        $currentUserMember = $group->members()->where('users.id', $userId)->first();
        if (!$currentUserMember || $currentUserMember->pivot->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized. Only admins can edit group details.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|min:3',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $group->update([
            'name' => $request->input('name'),
            'description' => $request->input('description')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Group details updated successfully.'
        ]);
    }

    /**
     * Update member role in a group chat.
     */
    public function updateMemberRole(Request $request, Group $group, User $user)
    {
        $userId = Auth::id();
        $currentUserMember = $group->members()->where('users.id', $userId)->first();
        if (!$currentUserMember || $currentUserMember->pivot->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized. Only admins can promote members.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'role' => 'required|string|in:admin,member',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $group->members()->updateExistingPivot($user->id, [
            'role' => $request->input('role')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Member role updated successfully.'
        ]);
    }

    /**
     * Leave a group chat.
     */
    public function leaveGroup(Group $group)
    {
        $userId = Auth::id();
        $isMember = $group->members()->where('users.id', $userId)->exists();
        if (!$isMember) {
            return response()->json(['success' => false, 'message' => 'You are not a member of this group.'], 400);
        }

        // Remove the member
        $group->members()->detach($userId);

        // Check if any members are left
        $remainingMembersCount = $group->members()->count();
        if ($remainingMembersCount === 0) {
            $group->delete();
        } else {
            // Check if any admins are left
            $adminsCount = $group->members()->wherePivot('role', 'admin')->count();
            if ($adminsCount === 0) {
                // Promote the oldest remaining member to admin
                $firstMember = $group->members()->orderBy('group_members.created_at', 'asc')->first();
                if ($firstMember) {
                    $group->members()->updateExistingPivot($firstMember->id, ['role' => 'admin']);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'You left the group.'
        ]);
    }

    /**
     * React to a message.
     */
    public function reactToMessage(Request $request, $messageId)
    {
        $validator = Validator::make($request->all(), [
            'reaction' => 'required|string|in:👍,❤️,😂,😮,😢,🙏',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $userId = Auth::id();
        $user = Auth::user();
        $reactionText = $request->input('reaction');

        $message = Message::findOrFail($messageId);

        // Check if user is sender, receiver, or a member of the group
        if ($message->group_id) {
            $group = $message->group;
            if (!$group->members()->where('users.id', $userId)->exists()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } else {
            if ($message->sender_id !== $userId && $message->receiver_id !== $userId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        }

        // Toggle the reaction
        $existingReaction = \App\Models\MessageReaction::where('message_id', $messageId)
            ->where('user_id', $userId)
            ->where('reaction', $reactionText)
            ->first();

        if ($existingReaction) {
            $existingReaction->delete();
            $action = 'removed';
        } else {
            \App\Models\MessageReaction::create([
                'message_id' => $messageId,
                'user_id' => $userId,
                'reaction' => $reactionText,
            ]);
            $action = 'added';
        }

        // Broadcast to receiver(s)
        if ($message->group_id) {
            $group = $message->group;
            $members = $group->members()->where('users.id', '!=', $userId)->get();
            foreach ($members as $member) {
                broadcast(new \App\Events\MessageReacted($messageId, $userId, $user->name, $reactionText, $action, $member->id))->toOthers();
            }
        } else {
            $receiverId = ($message->sender_id === $userId) ? $message->receiver_id : $message->sender_id;
            broadcast(new \App\Events\MessageReacted($messageId, $userId, $user->name, $reactionText, $action, $receiverId))->toOthers();
        }

        // Return updated reactions for this message
        $reactions = \App\Models\MessageReaction::where('message_id', $messageId)
            ->with('user')
            ->get();

        return response()->json([
            'success' => true,
            'action' => $action,
            'reactions' => $reactions,
        ]);
    }

    /**
     * Toggle block status for a contact.
     */
    public function toggleBlock($contactId)
    {
        $userId = Auth::id();
        if ($userId == $contactId) {
            return response()->json(['success' => false, 'message' => 'You cannot block yourself.'], 400);
        }

        $relationship = \App\Models\UserRelationship::firstOrCreate(
            ['user_id' => $userId, 'contact_id' => $contactId]
        );

        $relationship->is_blocked = !$relationship->is_blocked;
        $relationship->save();

        return response()->json([
            'success' => true,
            'is_blocked' => $relationship->is_blocked,
            'message' => $relationship->is_blocked ? 'Contact blocked successfully.' : 'Contact unblocked successfully.'
        ]);
    }

    /**
     * Toggle mute status for a contact.
     */
    public function toggleMute($contactId)
    {
        $userId = Auth::id();
        if ($userId == $contactId) {
            return response()->json(['success' => false, 'message' => 'You cannot mute yourself.'], 400);
        }

        $relationship = \App\Models\UserRelationship::firstOrCreate(
            ['user_id' => $userId, 'contact_id' => $contactId]
        );

        $relationship->is_muted = !$relationship->is_muted;
        $relationship->save();

        return response()->json([
            'success' => true,
            'is_muted' => $relationship->is_muted,
            'message' => $relationship->is_muted ? 'Notifications muted.' : 'Notifications unmuted.'
        ]);
    }

    /**
     * Get reactions for a message.
     */
    public function getReactions($messageId)
    {
        $reactions = \App\Models\MessageReaction::where('message_id', $messageId)
            ->with('user')
            ->get();

        return response()->json([
            'success' => true,
            'reactions' => $reactions,
        ]);
    }

    /**
     * Delete conversation history.
     */
    public function deleteConversation($id, \Illuminate\Http\Request $request)
    {
        $userId = Auth::id();
        $isGroup = $request->query('is_group') === 'true';

        if ($isGroup) {
            \App\Models\Message::where('group_id', $id)->delete();
            return response()->json([
                'success' => true,
                'message' => 'Group conversation deleted successfully.'
            ]);
        } else {
            \App\Models\Message::where(function ($q) use ($userId, $id) {
                $q->where('sender_id', $userId)->where('receiver_id', $id);
            })->orWhere(function ($q) use ($userId, $id) {
                $q->where('sender_id', $id)->where('receiver_id', $userId);
            })->delete();

            return response()->json([
                'success' => true,
                'message' => 'Conversation deleted successfully.'
            ]);
        }
    }

    /**
     * Search messages, users, and groups with advanced filters.
     */
    public function searchMessages(Request $request)
    {
        $userId = Auth::id();
        $searchTerm = $request->input('query');
        
        // Base query for messages this user has access to
        $groupIds = Auth::user()->groups()->pluck('groups.id')->toArray();
        
        $messageQuery = Message::query()
            ->where(function ($q) use ($userId, $groupIds) {
                $q->where('sender_id', $userId)
                  ->orWhere('receiver_id', $userId)
                  ->orWhereIn('group_id', $groupIds);
            });

        // 1. Text Search Filter
        if ($searchTerm) {
            if (strlen($searchTerm) >= 3 && \Illuminate\Support\Facades\DB::connection()->getDriverName() !== 'sqlite') {
                // MySQL Fulltext Search optimization
                $words = explode(' ', $searchTerm);
                $booleanQuery = '';
                foreach ($words as $word) {
                    $word = trim($word);
                    if ($word) {
                        $booleanQuery .= '+' . preg_replace('/[+\-><()~*\"@]+/', '', $word) . '* ';
                    }
                }
                $booleanQuery = trim($booleanQuery);
                
                if (!empty($booleanQuery)) {
                    $messageQuery->whereRaw("MATCH(message) AGAINST(? IN BOOLEAN MODE)", [$booleanQuery]);
                } else {
                    $messageQuery->where('message', 'like', '%' . $searchTerm . '%');
                }
            } else {
                $messageQuery->where('message', 'like', '%' . $searchTerm . '%');
            }
        }

        // 2. Date Range Filter
        if ($request->filled('start_date')) {
            $messageQuery->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $messageQuery->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // 3. Sender Filter
        if ($request->filled('sender_id')) {
            $messageQuery->where('sender_id', $request->input('sender_id'));
        }

        // 4. Conversation Filter
        if ($request->filled('conversation_id') && $request->filled('conversation_type')) {
            $cId = $request->input('conversation_id');
            $cType = $request->input('conversation_type');
            
            if ($cType === 'group') {
                $messageQuery->where('group_id', $cId);
            } else {
                $messageQuery->where(function ($q) use ($userId, $cId) {
                    $q->where(function ($sq) use ($userId, $cId) {
                        $sq->where('sender_id', $userId)->where('receiver_id', $cId);
                    })->orWhere(function ($sq) use ($userId, $cId) {
                        $sq->where('sender_id', $cId)->where('receiver_id', $userId);
                    });
                })->whereNull('group_id');
            }
        }

        // Paginate message results (10 items per page)
        $messages = $messageQuery->with(['sender', 'group', 'attachmentRelation'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Search Users matching query
        $users = collect();
        if ($searchTerm) {
            $users = User::where('id', '!=', $userId)
                ->where('name', 'like', '%' . $searchTerm . '%')
                ->limit(10)
                ->get();
        }

        // Search Groups matching query (only where user is a member)
        $groups = collect();
        if ($searchTerm) {
            $groups = Auth::user()->groups()
                ->where('name', 'like', '%' . $searchTerm . '%')
                ->limit(10)
                ->get();
        }

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'users' => $users,
            'groups' => $groups,
        ]);
    }
}
