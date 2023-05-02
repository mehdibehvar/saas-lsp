<?php

namespace App\Modules\Messenger\Message\Events;

use App\Core\User\Http\Resources\Api\V1\UserResource;
use App\Core\User\Entities\User;
use App\Modules\Messenger\Conversation\Http\Resources\Api\V1\ConversationResource;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Message\Http\Resources\Api\V1\MessageResource;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * User that sent the message
     *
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
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $user, Message $message, Conversation $conversation)
    {
        $this->user = UserResource::make($user);

        $this->message = MessageResource::make($message);

        $this->conversation = ConversationResource::make($conversation);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PresenceChannel('conversations.'.$this->conversation->id);
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
