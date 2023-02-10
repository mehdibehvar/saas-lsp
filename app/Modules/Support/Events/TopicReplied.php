<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;

class TopicReplied
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }
}
