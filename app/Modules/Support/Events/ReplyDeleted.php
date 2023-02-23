<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

class ReplyDeleted implements BusinessEvent
{
    public function __construct(public Reply $topic, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'حذف پاسخ تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function gamificationConditions(): array
    {
        return [
            'antiAction' => ReplyCreated::class,
            'label' => 'در صورت حذف پاسخ تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
        ];
    }

    public static function notificationConditions(): array
    {
        return [];
    }
}
