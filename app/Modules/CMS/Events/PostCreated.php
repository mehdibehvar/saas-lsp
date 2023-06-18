<?php

namespace App\Modules\CMS\Events;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Entities\Post;
use Illuminate\Queue\SerializesModels;

class PostCreated extends BaseBusinessEvent
{
    use SerializesModels;

    public User $creator;

    public function __construct(public Post $post, public User $author, User $creator = null)
    {
        $this->creator = $creator ?? UserService::user();
    }

    public static function toPersian(): string
    {
        return 'ایجاد پست جدید';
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
