<?php

namespace App\Modules\CMS\Events\Posts;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;

class PostPublished extends BaseBusinessEvent
{
    use PostCustomVariables;

    public function __construct(public Post $post, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'پست منتشر شد';
    }

    public static function entityVarName(): string
    {
        return 'post';
    }

    public static function conditions(): array
    {
        return [];
    }
}
