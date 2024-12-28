<?php

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\TargetUsers;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\FallbackAction;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;

final class ReplyDisliked extends BaseBusinessEvent
{
    public function __construct(public Reply $reply, public User $user)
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

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->setFallbackAction(
                new FallbackAction(
                    label: 'درصورت دیسلایک واحد های اختصاص داده شده مرتبط حذف خواهد شد.',
                    event: ReplyLiked::class
                )
            )
        ;
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->addTargetUserItem(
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
}
