<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Queue\SerializesModels;

class CommentDeleted extends BaseBusinessEvent
{
    use CommentCustomVariables;

    public function __construct(public Comment $comment, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'حذف شدن کامنت';
    }

    public static function entityVarName(): string
    {
        return 'comment';
    }
}
