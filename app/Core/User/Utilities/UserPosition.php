<?php

namespace App\Core\User\Utilities;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;

class UserPosition
{
    public static function isAManager(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        $managerPositions = Position::query()
            ->where('name_en', 'like', '%manager%')
            ->pluck('name_en')
            ->toArray();

        return $user->hasPosition(array_merge(['platform_owner'], $managerPositions));
    }
}
