<?php

namespace App\Modules\Support\Events;

use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;
use App\Core\User\Entities\User;

class TopicVerified
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }
}
