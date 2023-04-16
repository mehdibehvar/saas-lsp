<?php

namespace App\Modules\Messenger\Conversation\Jobs;

use App\Modules\Messenger\Conversation\Entities\ConversationUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Pusher\Pusher;

class UpdateLatestSeenOnlineUsersInConversation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $conversationId;

    public int $messageId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $conversationId, int $messageId)
    {
        $this->conversationId = $conversationId;
        $this->messageId = $messageId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $connection = config('broadcasting.connections.pusher');
        $pusher = new Pusher(
            $connection['key'],
            $connection['secret'],
            $connection['app_id'],
            $connection['options'] ?? []
        );
        $presenceUsers = $pusher->getPresenceUsers('presence-conversations.'.$this->conversationId);
        if (isset($presenceUsers->users)) {
            $users = $presenceUsers->users;
            if (count($users) > 0) {
                $userIds = collect($users)->pluck('id')->toArray();
                ConversationUser::whereConversationId($this->conversationId)
                    ->whereIn('user_id', $userIds)->update([
                        'latest_seen_at' => now(),
                    ]);
            }
        }
        SendMessageToConversationsList::dispatch($this->conversationId, $this->messageId);
    }
}
