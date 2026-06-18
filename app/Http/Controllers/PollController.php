<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Message;
use App\Models\Group;
use App\Events\PollUpdated;
use App\Services\NotificationServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PollController extends Controller
{
    protected NotificationServiceInterface $notificationService;

    /**
     * Create a new controller instance.
     */
    public function __construct(NotificationServiceInterface $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Store a newly created poll.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2|max:10',
            'options.*' => 'required|string|max:255',
            'expires_at' => 'nullable|date|after:now',
            'is_anonymous' => 'nullable|boolean',
            'group_id' => 'required|integer|exists:groups,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id();
        $groupId = $request->input('group_id');
        $group = Group::findOrFail($groupId);

        // Check group authorization
        if (!$group->members->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            $message = DB::transaction(function () use ($request, $userId, $groupId) {
                // 1. Create Poll
                $poll = Poll::create([
                    'created_by' => $userId,
                    'conversation_id' => $groupId,
                    'question' => $request->input('question'),
                    'expires_at' => $request->input('expires_at'),
                    'is_anonymous' => (bool) $request->input('is_anonymous', false),
                ]);

                // 2. Create Options
                foreach ($request->input('options') as $optionText) {
                    PollOption::create([
                        'poll_id' => $poll->id,
                        'option_text' => $optionText,
                    ]);
                }

                // 3. Create Chat Message Wrapper
                return Message::create([
                    'sender_id' => $userId,
                    'group_id' => $groupId,
                    'message' => '📊 Poll: ' . $poll->question,
                    'poll_id' => $poll->id,
                    'is_read' => false,
                    'is_seen' => false,
                ]);
            });

            $message->load(['sender', 'group', 'attachmentRelation', 'poll.options', 'poll.votes']);

            // Send notification/broadcast to other group participants
            $this->notificationService->send($message);

            // Render single message HTML for sender
            $messageHtml = view('chat.partials.single-message', [
                'message' => $message,
                'isSender' => true,
                'isGroup' => true
            ])->render();

            return response()->json([
                'success' => true,
                'message' => $messageHtml,
                'message_model' => $message
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database transaction failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cast or toggle a vote on a poll.
     */
    public function vote(Request $request, Poll $poll)
    {
        $validator = Validator::make($request->all(), [
            'option_id' => 'required|integer|exists:poll_options,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id();
        $optionId = $request->input('option_id');

        // Check option belongs to the poll
        $option = PollOption::where('poll_id', $poll->id)->where('id', $optionId)->first();
        if (!$option) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid option selected for this poll.'
            ], 422);
        }

        // Check group authorization
        $group = Group::find($poll->conversation_id);
        if (!$group || !$group->members->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Check expiration
        if ($poll->expires_at && $poll->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'This poll has expired and is locked.'
            ], 422);
        }

        // Handle single vote constraint
        $existingVote = PollVote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingVote) {
            if ($existingVote->option_id === (int) $optionId) {
                // Clicked the same option again: toggle vote off (remove vote)
                $existingVote->delete();
            } else {
                // Clicked a different option: change vote
                $existingVote->update([
                    'option_id' => $optionId
                ]);
            }
        } else {
            // No previous vote: create new vote
            PollVote::create([
                'poll_id' => $poll->id,
                'option_id' => $optionId,
                'user_id' => $userId
            ]);
        }

        // Trigger real-time Echo updates
        broadcast(new PollUpdated($poll))->toOthers();

        // Load fresh counts and voters
        $poll->load(['options.votes.user', 'votes']);

        return response()->json([
            'success' => true,
            'message' => 'Vote recorded successfully',
            'poll' => $this->formatPollResponse($poll)
        ]);
    }

    /**
     * Clear active vote from a poll.
     */
    public function clearVote(Request $request, Poll $poll)
    {
        $userId = Auth::id();

        // Check group authorization
        $group = Group::find($poll->conversation_id);
        if (!$group || !$group->members->contains($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Check expiration
        if ($poll->expires_at && $poll->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'This poll has expired and is locked.'
            ], 422);
        }

        // Delete user's votes for this poll
        PollVote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->delete();

        // Trigger real-time Echo updates
        broadcast(new PollUpdated($poll))->toOthers();

        // Load fresh counts
        $poll->load(['options.votes.user', 'votes']);

        return response()->json([
            'success' => true,
            'message' => 'Vote removed successfully',
            'poll' => $this->formatPollResponse($poll)
        ]);
    }

    /**
     * Structure poll payload for client JSON updates.
     */
    protected function formatPollResponse(Poll $poll): array
    {
        $totalVotes = $poll->votes->count();
        $userVote = $poll->votes->where('user_id', Auth::id())->first();

        $options = $poll->options->map(function ($opt) use ($totalVotes) {
            $votesCount = $opt->votes->count();
            $percent = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
            
            $voters = [];
            if (!$opt->poll->is_anonymous) {
                $voters = $opt->votes->map(function ($v) {
                    return [
                        'user_id' => $v->user_id,
                        'name' => $v->user?->name ?? 'User',
                        'avatar_url' => $v->user?->avatar_url,
                    ];
                })->toArray();
            }

            return [
                'id' => $opt->id,
                'option_text' => $opt->option_text,
                'votes_count' => $votesCount,
                'percentage' => $percent,
                'voters' => $voters
            ];
        });

        return [
            'id' => $poll->id,
            'question' => $poll->question,
            'is_anonymous' => $poll->is_anonymous,
            'expires_at' => $poll->expires_at ? $poll->expires_at->toISOString() : null,
            'is_expired' => $poll->expires_at ? $poll->expires_at->isPast() : false,
            'total_votes' => $totalVotes,
            'user_vote_option_id' => $userVote ? $userVote->option_id : null,
            'options' => $options
        ];
    }
}
