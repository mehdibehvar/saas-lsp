<?php

namespace Modules\Support\Events;

use Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use Modules\Support\Entities\Reply;

class TopicReplied
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }
}
