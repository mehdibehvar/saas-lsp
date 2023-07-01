<?php

namespace App\Modules\CMS\Events\Hooks;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Queue\SerializesModels;

class HookPublished extends BaseBusinessEvent
{
    use SerializesModels, HookCustomVariables;

    public User $creator;

    public function __construct(public Hook $post, User $creator = null)
    {
        $this->creator = $creator ?? UserService::user();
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
