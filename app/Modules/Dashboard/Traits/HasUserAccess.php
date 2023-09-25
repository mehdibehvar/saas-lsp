<?php

namespace App\Modules\Dashboard\Traits;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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

    public function allowedRoles()
    {
        if (isset($this->relations['allowedRoles']) && $this->relations['allowedRoles']) {
            return $this->relations['allowedRoles'];
        }

        $this->relations['allowedRoles'] = Position::query()
            ->whereIn('name_en', $this->allowed_roles)
            ->get(['name_fa', 'name_en']);

        return $this->relations['allowedRoles'];
    }

    public function allowedUsers()
    {
        if (isset($this->relations['allowedUsers']) && $this->relations['allowedUsers']) {
            return $this->relations['allowedUsers'];
        }

        $this->relations['allowedUsers'] = User::query()
            ->whereIn('id', $this->allowed_users)
            ->get(['id', 'email', 'display_name']);

        return $this->relations['allowedUsers'];
    }
}
