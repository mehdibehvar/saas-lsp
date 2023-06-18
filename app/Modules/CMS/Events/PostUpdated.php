<?php

namespace App\Modules\CMS\Events;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Entities\Post;
use Illuminate\Queue\SerializesModels;

class PostUpdated extends BaseBusinessEvent
{
    use SerializesModels;

    public User $user;

    public function __construct(public Post $post, User $user = null)
    {
        $this->user = $user ?? UserService::user();
    }

    public static function toPersian(): string
    {
        return 'پست بروز شد';
    }

    public static function entityVarName(): string
    {
        return 'post';
    }

    public static function conditions(): array
    {
        return [];
    }

    public static function customVariables(): array
    {
        return [];
    }
}
