<?php

namespace App\Modules\Support\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Shared\Contract\BaseGamificationEvent;
use App\Modules\Support\Entities\Reply;

class ReplyDeleted extends BaseGamificationEvent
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

    public static function requiredConditions(): array
    {
        return [
            'antiAction' => ReplyCreated::class,
            'label' => 'در صورت حذف پاسخ تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
        ];
    }
}
