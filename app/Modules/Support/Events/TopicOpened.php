<?php

namespace Modules\Support\Events;

use Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use Modules\Support\Entities\Topic;

class TopicOpened
{
    use SerializesModels;

    public function __construct(public Topic $topic, public User $user)
    {
    }
}
