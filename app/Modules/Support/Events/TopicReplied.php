<?php

namespace App\Modules\Support\Events;

use App\Core\Event\Contract\GamificationEvent;
use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;

class TopicReplied implements GamificationEvent
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }

    public function toPersian(): string
    {
        return 'پاسخ داده شدن تاپیک پشتیبانی';
    }

    public function requiredFieldInConditions(): array
    {
        return [];
    }
}
