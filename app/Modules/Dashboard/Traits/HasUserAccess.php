<?php

namespace App\Modules\Dashboard\Traits;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

trait HasUserAccess
{
    public function scopeUserHaveAccess(Builder $query, User $user)
    {
        $userPosition = $user->position?->name_en;
        $userId = $user->id;

        return $query
            ->where(function (Builder $query) use ($userPosition, $userId) {
                $query->whereNull('allowed_roles')
                    ->orWhereJsonLength('allowed_roles', '=', 0)
                    ->orWhereJsonContains('allowed_roles', $userPosition)
                    ->orWhereJsonContains('allowed_users', $userId);
            });
    }
}
