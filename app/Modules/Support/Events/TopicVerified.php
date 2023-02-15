<?php

namespace App\Modules\Support\Events;

use App\Core\Event\Contract\GamificationEvent;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;
use App\Core\User\Entities\User;

class TopicVerified implements GamificationEvent
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }

    public function toPersian(): string
    {
        return 'حل شدن تاپیک پشتیبانی';
    }

    public function requiredFieldInConditions(): array
    {
        return [];
    }
}
