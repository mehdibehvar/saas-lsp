<?php

namespace App\Modules\Gamification\Badge\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Badge\Entities\UserBadge;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\Gamification\Badge\Events\BadgeAssignedToTheUser;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use Illuminate\Foundation\Bus\Dispatchable;

class BadgeAssignment
{
    use Dispatchable;

    public function handle(UnitAssignedToTheUser $event)
    {
        $user = $event->user;
        $badges = Badge::query()
            ->where('is_active', '=', 1)
            ->get();

        foreach ($badges as $badge) {
            if (! $this->UserRoleIsValid($badge->assignment_conditions, $user)) {
                continue;
            }

            if (UserBadge::userHaveBadge($user->id, $badge->id)) {
                continue;
            }

            if (! $this->hasUserEarnRequiredUnits($badge, $user)) {
                continue;
            }

            $this->giveBadgeToTheUser($user, $badge);
            event(new BadgeAssignedToTheUser($badge, $user));
        }
    }

    private function requiredUnitsExists($assignmentCondition): bool
    {
        return isset($assignmentCondition['required_units']);
    }

    private function UserRoleIsValid($assignmentCondition, User $user): bool
    {
        return isset($assignmentCondition['roles']) && $user->hasRole($assignmentCondition['roles']);
    }

    private function giveBadgeToTheUser(User $user, mixed $badge)
    {
        $userBadge = new UserBadge;
        $userBadge->user_id = $user->id;
        $userBadge->badge_id = $badge->id;
        $userBadge->save();
    }

    private function hasUserEarnRequiredUnits(mixed $badge, User $user): bool
    {
        if (! $this->requiredUnitsExists($badge->assignment_conditions)) {
            return false;
        }

        $earned = true;
        foreach ($badge->assignment_conditions['required_units'] as $unitId => $requiredUnits) {
            $earned = $earned && Unit::getSumAvailableUnits($user, $unitId) >= $requiredUnits;
        }

        return $earned;
    }
}
