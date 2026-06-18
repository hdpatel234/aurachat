<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\AIService;
use App\Events\ConversationSummaryUpdated;

class SummarizeConversationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The conversation identifier.
     *
     * @var string
     */
    protected string $conversationId;

    /**
     * Create a new job instance.
     *
     * @param string $conversationId
     */
    public function __construct(string $conversationId)
    {
        $this->conversationId = $conversationId;
    }

    /**
     * Execute the job.
     *
     * @param \App\Services\AIService $aiService
     * @return void
     */
    public function handle(AIService $aiService): void
    {
        $summary = $aiService->summarizeConversation($this->conversationId);

        if ($summary) {
            // Broadcast the summary update to other participants in real-time
            broadcast(new ConversationSummaryUpdated($summary))->toOthers();
        }
    }
}
