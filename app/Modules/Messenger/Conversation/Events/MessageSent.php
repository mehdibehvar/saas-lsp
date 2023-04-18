<?php

namespace App\Modules\Messenger\Conversation\Events;

use App\Core\User\Entities\User;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Conversation\Http\Resources\Api\V1\ConversationResource;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Message\Http\Resources\Api\V1\MessageResource;
use App\Core\User\Http\Resources\Api\V1\UserResource;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var User
     */
    public $user;

    /**
     * Message details
     *
     * @var Message
     */
    public $message;

    /**
     * @var Conversation
     */
    public $conversation;

    /**
     * @var int
     */
    public $unreadMessageCount;

    /**
     * @var User
     */
    public $sender;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $user, User $sender, Conversation $conversation, Message $message, int $unreadMessageCount)
    {
        $this->user = UserResource::make($user);
        $this->sender = UserResource::make($sender);
        $this->conversation = ConversationResource::make($conversation);
        $this->message = MessageResource::make($message);
        $this->unreadMessageCount = $unreadMessageCount;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('users.'.$this->user->id);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
