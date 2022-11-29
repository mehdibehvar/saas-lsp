<?php

namespace Modules\Support\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Support\Entities\Reply;
use Core\User\Entities\User;

class TopicVerified
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }
}
