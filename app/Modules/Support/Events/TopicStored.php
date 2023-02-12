<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Topic;

class TopicStored
{
    use SerializesModels;

    public function __construct(public Topic $topic, public User $user)
    {
    }
}
