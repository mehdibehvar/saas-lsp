<?php

namespace App\Core\Mentor\Events;

use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;

class MentorAssigned
{
    use SerializesModels;

    public function __construct(public User $mentor)
    {
    }
}
