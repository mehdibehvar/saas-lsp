<?php

namespace App\Modules\CMS\Events\Hooks;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Hook;

class HookDeleted extends BaseBusinessEvent
{
    use HookCustomVariables;

    public function __construct(public Hook $hook, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'قلاب حذف شد';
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
