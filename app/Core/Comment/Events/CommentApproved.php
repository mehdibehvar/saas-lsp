<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Queue\SerializesModels;

class CommentApproved extends BaseBusinessEvent
{
    use SerializesModels, CommentCustomVariables;

    public User $creator;

    public function __construct(public Comment $comment, User $creator = null)
    {
        $this->creator = $creator ?? UserService::user();
    }

    public static function toPersian(): string
    {
        return sprintf('کامنت منتشر شد');
    }

    public static function entityVarName(): string
    {
        return 'comment';
    }

    public static function conditions(): array
    {
        return [];
    }
}
