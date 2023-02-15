<?php

namespace App\Modules\Support\Events;

use App\Core\Event\Contract\GamificationEvent;
use App\Core\User\Entities\User;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Topic;

class TopicStored implements GamificationEvent
{
    use SerializesModels;

    public function __construct(public Topic $topic, public User $user)
    {
    }

    public function toPersian(): string
    {
        return 'ایجاد تاپیک پشتیبانی جدید';
    }

    public function requiredFieldInConditions(): array
    {
        return [];
    }
}
