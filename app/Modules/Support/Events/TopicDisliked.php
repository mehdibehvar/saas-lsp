<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicDisliked implements BusinessEvent
{
    public function __construct(public Topic $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دیسلایک تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function gamificationConditions(): array
    {
        return [
            'antiAction' => TopicLiked::class,
            'label' => 'درصورت دیسلایک واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }

    public static function notificationConditions(): array
    {
        return [];
    }
}
