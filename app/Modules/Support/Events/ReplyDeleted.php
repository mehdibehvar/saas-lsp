<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\AsAntiAction;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\AntiAction;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

final class ReplyDeleted extends BaseBusinessEvent implements AsAntiAction
{
    public function __construct(public Reply $reply, public User $user)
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

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'support_replies.replier_id',
                new TargetUserItem(
                    label: 'ایجاد کننده رپلای',
                    callback: static function (self $event) {
                        return $event->reply->replier;
                    },
                )
            )
        ;
    }

    public static function getAntiAction(): AntiAction
    {
        return new AntiAction(
            label: 'در صورت حذف پاسخ تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
            event: ReplyCreated::class
        );
    }
}
