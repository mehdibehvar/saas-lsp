<?php

namespace App\Modules\Gamification\Badge\Listeners;

use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Badge\Entities\UserBadge;
use App\Modules\Gamification\Badge\Events\BadgeAssignedToTheUser;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use App\Core\General\Services\BusinessEvent\EventActorExtractor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class BadgeAssignment implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(UnitAssignedToTheUser $event): void
    {
        $user = EventActorExtractor::getActor($event);
        if (is_null($user)) {
            return;
        }
        $badges = Badge::query()
            ->where('is_active', '=', 1)
            ->get();

        foreach ($badges as $badge) {
            $positions = $badge->assignment_conditions['positions'] ?? [];
            if (!$this->checkUserPosition($user, $positions)) {
                continue;
            }

            if (UserBadge::userHaveBadge($user->id, $badge->id)) {
                continue;
            }

            if (!$this->hasUserEarnRequiredUnits($badge, $user)) {
                continue;
            }

            $this->giveBadgeToTheUser($user, $badge);
            event(new BadgeAssignedToTheUser($badge, $user));
        }
    }

    private function checkUserPosition(User $user, array $positions): bool
    {
        return $positions && \in_array($user->position?->name_en, $positions, true);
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
        if (!isset($badge->assignment_conditions['required_units'])) {
            return false;
        }

        $earned = true;
        foreach ($badge->assignment_conditions['required_units'] as $unitId => $requiredUnits) {
            $earned = $earned && Unit::getSumAvailableUnits($user, $unitId) >= $requiredUnits;
        }

        return $earned;
    }
}
