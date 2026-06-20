<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;
use App\Services\AIMemoryService;
use App\Events\ConversationMemoryUpdated;

class ProcessMessageForMemoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The message ID.
     */
    protected int $messageId;

    /**
     * Create a new job instance.
     *
     * @param int $messageId
     */
    public function __construct(int $messageId)
    {
        $this->messageId = $messageId;
    }

    /**
     * Execute the job.
     *
     * @param AIMemoryService $memoryService
     * @return void
     */
    public function handle(AIMemoryService $memoryService): void
    {
        $message = Message::with('sender')->find($this->messageId);
        
        if ($message) {
            $memory = $memoryService->processMessage($message);

            if ($memory) {
                // Broadcast the new memory in real-time to participants
                broadcast(new ConversationMemoryUpdated($memory));
            }
        }
    }
}
