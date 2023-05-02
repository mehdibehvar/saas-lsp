<?php

namespace App\Modules\Messenger\Conversation\Jobs;

use App\Modules\Messenger\Conversation\Events\MessageSent;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Message\Entities\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendMessageToConversationsList implements ShouldQueue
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
        $conversation = Conversation::find($this->conversationId);
        $users = $conversation
            ->users()
            ->where('user_id', '!=', auth()->id())
            ->get();
        $message = Message::find($this->messageId);
        $sender = $message->sender;
        foreach ($users as $user) {
            $lastSeenAt = is_null($user->pivot->latest_seen_at) ? $conversation->created_at : $user->pivot->latest_seen_at;

            $unreadMessageCount = Message::whereConversationId($this->conversationId)
                ->where('created_at', '>=', $lastSeenAt)->count();

            if ($unreadMessageCount > 0) {
                broadcast(new MessageSent($user, $sender, $conversation, $message, $unreadMessageCount));
            }
        }
    }
}
