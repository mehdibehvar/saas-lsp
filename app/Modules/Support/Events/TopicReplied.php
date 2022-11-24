<?php

namespace Modules\Support\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Support\Entities\Reply;
use Modules\User\Entities\User;

class TopicReplied
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }
}
