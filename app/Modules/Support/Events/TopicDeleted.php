<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicDeleted implements BusinessEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'حذف تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function gamificationConditions(): array
    {
        return [
            'antiAction' => TopicCreated::class,
            'label' => 'در صورت حذف تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
        ];
    }

    public static function notificationConditions(): array
    {
        return [];
    }
}
