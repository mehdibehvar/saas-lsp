<?php

namespace App\Core\Comment\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use Illuminate\Support\Collection;

trait CommentAvailableUsers
{
    public static function targetUsers(): Collection
    {
        return parent::targetUsers()
            ->put(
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
