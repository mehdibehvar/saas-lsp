<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

class ReplyDisliked implements BusinessEvent
{
    public function __construct(public Reply $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'دیسلایک پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function gamificationConditions(): array
    {
        return [
            'antiAction' => ReplyLiked::class,
            'label' => 'درصورت دیسلایک واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
        ];
    }

    public static function notificationConditions(): array
    {
        return [];
    }
}
