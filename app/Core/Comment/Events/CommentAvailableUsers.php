<?php

namespace App\Core\Comment\Events;

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

trait CommentAvailableUsers
{
    public static function targetUsers(): AvailableUsersContract
    {
        return parent::targetUsers()
            ->addTargetUserItem(
                'core_comments.author_id',
                new TargetUserItem(
                    'نویسنده کامنت',
                    static function (self $event) {
                        return $event->comment->user;
                    }
                )
            );
    }
}
