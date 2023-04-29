<?php

namespace App\Modules\Messenger\Conversation\Jobs;

use App\Modules\Messenger\Conversation\Entities\ConversationUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateLatestDeliveryConversation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $conversationId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $conversationId)
    {
        $this->conversationId = $conversationId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ConversationUser::whereConversationId($this->conversationId)
            ->update([
                'latest_delivery_at' => now(),
            ]);
    }
}
