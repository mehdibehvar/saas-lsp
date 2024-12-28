<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;

class CommentApproved extends BaseBusinessEvent
{
    use CommentCustomVariables;
    use CommentAvailableUsers;

    public function __construct(
        public Comment $comment,
        public User    $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'منتشر شدن کامنت';
    }

    public static function entityVarName(): string
    {
        return 'comment';
    }
}
