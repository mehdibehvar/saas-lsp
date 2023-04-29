<?php

namespace App\Modules\Messenger\Message\Observers;

use App\Modules\Messenger\Conversation\Jobs\UpdateLatestDeliveryConversation;
use App\Modules\Messenger\Message\Entities\Message;

class MessageObserver
{
    public function created(Message $message)
    {
        UpdateLatestDeliveryConversation::dispatch($message->conversation_id);
    }

    public function updated(Message $message)
    {
    }

    public function deleted(Message $message)
    {
    }
}
