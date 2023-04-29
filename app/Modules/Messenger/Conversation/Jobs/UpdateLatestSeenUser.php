<?php

namespace App\Modules\Messenger\Conversation\Jobs;

use App\Modules\Messenger\Conversation\Entities\ConversationUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateLatestSeenUser implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $conversationId;

    public int $userId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $conversationId, int $userId)
    {
        $this->conversationId = $conversationId;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ConversationUser::whereUserId($this->userId)
            ->whereConversationId($this->conversationId)
            ->update([
                'latest_seen_at' => now(),
            ]);
    }
}
