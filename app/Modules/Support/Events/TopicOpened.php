<?php

namespace Modules\Support\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Support\Entities\Topic;
use Modules\User\Entities\User;

class TopicOpened
{
    use SerializesModels;

    public function __construct(public Topic $topic, public User $user)
    {
    }
}
