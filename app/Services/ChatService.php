<?php

namespace App\Services;

use App\Models\User;
use App\Models\Message;
use App\Models\UserStatus;
use App\Models\Group;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ChatService
{
    /**
     * Get list of contacts for the sidebar.
     */
    public function getContactList($userId, $searchQuery = null)
    {
        $query = User::where('id', '!=', $userId);

        if ($searchQuery) {
            $query->where('name', 'like', '%' . $searchQuery . '%');
        }

        $users = $query->with(['status'])->get();

        return $users->map(function ($user) use ($userId) {
            // Find last message between logged in user and this contact
            $lastMessage = Message::where(function ($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })->orderBy('created_at', 'desc')->first();

            // Count unread messages sent by this contact to the logged in user
            $unreadCount = Message::where('sender_id', $user->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();

            $user->last_message = $lastMessage;
            $user->unread_count = $unreadCount;
            
            // Check if this contact is muted by the logged in user
            $user->is_muted = \App\Models\UserRelationship::where('user_id', $userId)
                ->where('contact_id', $user->id)
                ->where('is_muted', true)
                ->exists();

            return $user;
        })->sortByDesc(function ($user) {
            // Users with active conversations should appear first
            if ($user->last_message) {
                return $user->last_message->created_at->timestamp;
            }
            return 0;
        })->values();
    }

    /**
     * Send a message from one user to another.
     */
    public function sendMessage($senderId, $receiverId, $messageText, ?UploadedFile $attachment = null, ?int $attachmentId = null)
    {
        $attachmentPath = null;
        if ($attachment && $attachment->isValid()) {
            $attachmentPath = $attachment->store('attachments', 'public');
        }

        $linkMetadata = $this->getLinkMetadataForText($messageText);

        $message = Message::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $messageText ?? '',
            'attachment' => $attachmentPath,
            'is_read' => false,
            'is_seen' => false,
            'status' => 'sent',
            'link_metadata' => $linkMetadata,
        ]);

        if ($attachmentId) {
            $attachmentModel = \App\Models\Attachment::find($attachmentId);
            if ($attachmentModel) {
                $attachmentModel->update(['message_id' => $message->id]);
            }
        }

        // Auto summarize check
        $conversationId = 'direct_' . min($senderId, $receiverId) . '_' . max($senderId, $receiverId);
        $this->checkAndTriggerAutoSummary($conversationId);

        return $message;
    }

    /**
     * Get chat history between two users.
     */
    public function getChatHistory($userId, $contactId)
    {
        return Message::where(function ($q) use ($userId, $contactId) {
            $q->where('sender_id', $userId)->where('receiver_id', $contactId);
        })->orWhere(function ($q) use ($userId, $contactId) {
            $q->where('sender_id', $contactId)->where('receiver_id', $userId);
        })
        ->with(['reactions', 'reactions.user', 'attachmentRelation', 'poll', 'poll.options', 'poll.options.votes.user', 'poll.creator'])
        ->orderBy('created_at', 'asc')
        ->get();
    }

    /**
     * Mark messages from a contact as read/seen.
     */
    public function markAsRead($userId, $contactId)
    {
        return Message::where('sender_id', $contactId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'is_seen' => true,
                'is_delivered' => true,
                'status' => 'seen',
            ]);
    }

    /**
     * Mark all undelivered messages for a user as delivered.
     */
    public function markMessagesAsDeliveredForUser($userId)
    {
        $undeliveredMessages = Message::where('receiver_id', $userId)
            ->where('is_delivered', false)
            ->where('is_read', false)
            ->where('is_seen', false)
            ->get();

        foreach ($undeliveredMessages as $msg) {
            $msg->update([
                'is_delivered' => true,
                'status' => 'delivered'
            ]);
            broadcast(new \App\Events\MessageDelivered($userId, $msg->sender_id, $msg->id))->toOthers();
        }

        return $undeliveredMessages->count();
    }

    /**
     * Update user online/offline status.
     */
    public function updateUserStatus($userId, bool $isOnline)
    {
        return UserStatus::updateOrCreate(
            ['user_id' => $userId],
            [
                'is_online' => $isOnline,
                'last_seen' => now(),
            ]
        );
    }

    /**
     * Get list of groups the user belongs to.
     */
    public function getGroupList($userId, $searchQuery = null)
    {
        $user = User::findOrFail($userId);
        $query = $user->groups();

        if ($searchQuery) {
            $query->where('groups.name', 'like', '%' . $searchQuery . '%');
        }

        $groups = $query->get();

        return $groups->map(function ($group) use ($userId) {
            // Find last message in this group
            $lastMessage = Message::where('group_id', $group->id)
                ->with(['sender'])
                ->orderBy('created_at', 'desc')
                ->first();

            // Count unread group messages since user's last interaction
            $member = \App\Models\GroupMember::where('group_id', $group->id)
                ->where('user_id', $userId)
                ->first();

            $lastRead = $member ? $member->updated_at : now();

            $unreadCount = Message::where('group_id', $group->id)
                ->where('sender_id', '!=', $userId)
                ->where('created_at', '>', $lastRead)
                ->count();

            $group->last_message = $lastMessage;
            $group->unread_count = $unreadCount;
            $group->is_group = true;

            return $group;
        });
    }

    /**
     * Create a new chat group.
     */
    public function createGroup($name, array $userIds, $creatorId)
    {
        // Ensure creator is in the list
        if (!in_array($creatorId, $userIds)) {
            $userIds[] = $creatorId;
        }

        $group = Group::create([
            'name' => $name,
            'created_by' => $creatorId,
        ]);

        foreach ($userIds as $id) {
            $role = ($id == $creatorId) ? 'admin' : 'member';
            \App\Models\GroupMember::create([
                'group_id' => $group->id,
                'user_id' => $id,
                'role' => $role,
            ]);
        }

        return $group;
    }

    /**
     * Get chat history of a group.
     */
    public function getGroupChatHistory($groupId)
    {
        return Message::where('group_id', $groupId)
            ->with(['sender', 'reactions', 'reactions.user', 'attachmentRelation', 'poll', 'poll.options', 'poll.options.votes.user', 'poll.creator'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Send a message to a group.
     */
    public function sendGroupMessage($senderId, $groupId, $messageText, ?UploadedFile $attachment = null, ?int $attachmentId = null)
    {
        $attachmentPath = null;
        if ($attachment && $attachment->isValid()) {
            $attachmentPath = $attachment->store('attachments', 'public');
        }

        $linkMetadata = $this->getLinkMetadataForText($messageText);

        $message = Message::create([
            'sender_id' => $senderId,
            'group_id' => $groupId,
            'message' => $messageText ?? '',
            'attachment' => $attachmentPath,
            'is_read' => false,
            'is_seen' => false,
            'link_metadata' => $linkMetadata,
        ]);

        if ($attachmentId) {
            $attachmentModel = \App\Models\Attachment::find($attachmentId);
            if ($attachmentModel) {
                $attachmentModel->update(['message_id' => $message->id]);
            }
        }

        // Touch the sender's own membership updated_at so they don't count their own message as unread
        \App\Models\GroupMember::where('group_id', $groupId)
            ->where('user_id', $senderId)
            ->update(['updated_at' => now()]);

        // Auto summarize check
        $conversationId = 'group_' . $groupId;
        $this->checkAndTriggerAutoSummary($conversationId);

        return $message;
    }

    /**
     * Mark all messages in a group as read/seen for a user.
     */
    public function markGroupAsRead($userId, $groupId)
    {
        return \App\Models\GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->update(['updated_at' => now()]);
    }

    /**
     * Scan message text for URLs, fetch OpenGraph metadata, and return it.
     */
    public function getLinkMetadataForText(?string $text): ?array
    {
        if (empty($text)) {
            return null;
        }

        // Match first URL in text
        if (preg_match('/https?:\/\/[^\s]+/i', $text, $matches)) {
            $url = $matches[0];
            return $this->fetchUrlMetadata($url);
        }

        return null;
    }

    /**
     * Fetch OpenGraph metadata from a URL.
     */
    public function fetchUrlMetadata(string $url): ?array
    {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 3, // 3 seconds timeout
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36'
                ]
            ]);
            $html = @file_get_contents($url, false, $context);
            if (!$html) {
                return null;
            }

            // Suppress DOM parser warnings
            libxml_use_internal_errors(true);
            $doc = new \DOMDocument();
            @$doc->loadHTML($html);
            libxml_clear_errors();

            $tags = $doc->getElementsByTagName('meta');
            $metadata = [
                'url' => $url,
                'title' => null,
                'description' => null,
                'image' => null,
            ];

            foreach ($tags as $tag) {
                $property = $tag->getAttribute('property');
                $name = $tag->getAttribute('name');
                $content = $tag->getAttribute('content');

                if ($property === 'og:title' || $name === 'twitter:title') {
                    $metadata['title'] = $content;
                } elseif ($property === 'og:description' || $name === 'description' || $name === 'twitter:description') {
                    $metadata['description'] = $content;
                } elseif ($property === 'og:image' || $name === 'twitter:image') {
                    $metadata['image'] = $content;
                }
            }

            // Fallback to page title if og:title is empty
            if (empty($metadata['title'])) {
                $titleTags = $doc->getElementsByTagName('title');
                if ($titleTags->length > 0) {
                    $metadata['title'] = $titleTags->item(0)->textContent;
                }
            }

            // Clean up values
            $metadata['title'] = $metadata['title'] ? trim($metadata['title']) : null;
            $metadata['description'] = $metadata['description'] ? trim($metadata['description']) : null;
            $metadata['image'] = $metadata['image'] ? trim($metadata['image']) : null;

            // If we have at least a title or description, return it
            if ($metadata['title'] || $metadata['description']) {
                return $metadata;
            }
        } catch (\Exception $e) {
            // Ignore
        }

        return null;
    }

    /**
     * Check if the total message count is a multiple of 50 and trigger background summarization.
     */
    protected function checkAndTriggerAutoSummary(string $conversationId): void
    {
        try {
            $count = 0;
            if (str_starts_with($conversationId, 'group_')) {
                $groupId = substr($conversationId, 6);
                $count = Message::where('group_id', $groupId)->count();
            } elseif (str_starts_with($conversationId, 'direct_')) {
                $parts = explode('_', $conversationId);
                $id1 = $parts[1] ?? null;
                $id2 = $parts[2] ?? null;
                if ($id1 && $id2) {
                    $count = Message::whereNull('group_id')
                        ->where(function ($q) use ($id1, $id2) {
                            $q->where('sender_id', $id1)->where('receiver_id', $id2)
                              ->orWhere('sender_id', $id2)->where('receiver_id', $id1);
                        })->count();
                }
            }

            if ($count > 0 && $count % 50 === 0) {
                \App\Jobs\SummarizeConversationJob::dispatch($conversationId);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Auto summary trigger failed: ' . $e->getMessage());
        }
    }
}
