<?php

namespace Modules\Core\Events;

use Illuminate\Queue\SerializesModels;

class MentorAssigned
{
    use SerializesModels;

    public function __construct(public User $mentor)
    {
    }
}
