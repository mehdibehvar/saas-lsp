<?php

namespace App\Modules\CMS\Events\Hooks;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Hook;

class HookPublished extends BaseBusinessEvent
{
    use HookCustomVariables;

    public function __construct(public Hook $post, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'قلاب منتشر شد';
    }

    public static function entityVarName(): string
    {
        return 'hook';
    }

    public static function conditions(): array
    {
        return [];
    }
}
