<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

class TopicDeleted extends SupportEvent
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

    public static function conditions(): array
    {
        return [
            'antiAction' => TopicCreated::class,
            'label' => 'در صورت حذف تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
        ];
    }
}
