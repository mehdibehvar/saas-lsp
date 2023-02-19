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
        $userUnit = $event->userUnit;
        $user = $event->user;
        $badges = Badge::query()->get();

        foreach ($badges as $badge) {

            if (UserBadge::userHaveBadge($user->id, $badge->id)) {
                continue;
            }

            if ($this->existRequiredUnit($badge->assignment_conditions, $userUnit)) {
                continue;
            }

            if ($this->UserRoleIsValid($badge->assignment_conditions, $user)) {
                continue;
            }

            $requiredUnits = $badge->assignment_conditions['required_units'][$userUnit->unit_id];
            if ($requiredUnits > Unit::getSumAvailableUnits($user, $userUnit->unit_id)) {
                continue;
            }

            $this->giveBadgeToTheUser($user, $badge);
            event(new BadgeAssignedToTheUser($badge, $user));
        }
    }

    private function existRequiredUnit($assignmentCondition, UserUnit $userUnit): bool
    {
        return ! isset($assignmentCondition['required_units'][$userUnit->unit_id]);
    }

    private function UserRoleIsValid($assignmentCondition, User $user): bool
    {
        return isset($assignmentCondition['roles']) && ! $user->hasRole($assignmentCondition['roles']);
    }

    private function giveBadgeToTheUser(User $user, mixed $badge)
    {
        $userBadge = new UserBadge;
        $userBadge->user_id = $user->id;
        $userBadge->badge_id = $badge->id;
        $userBadge->save();
    }
}
