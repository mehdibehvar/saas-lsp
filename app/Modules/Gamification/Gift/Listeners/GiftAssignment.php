<?php

namespace App\Modules\Gamification\Gift\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Entities\UserGift;
use App\Modules\Gamification\Gift\Events\GiftUnlockedForUser;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Shared\Utilities\GamificationEventUtil;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;

class GiftAssignment
{
    use Dispatchable;

    public function handle(GamificationEvent $gamificationEvent)
    {
        $currentEvent = $this->getEvent(get_class($gamificationEvent));
        if (! $currentEvent) {
            return;
        }

        $unlockConditions = $this->getUnlockConditionsForCurrentEvent($currentEvent);

        foreach ($unlockConditions as $unlockCondition) {
            if ($this->giftAlreadyGivenToTheUser($gamificationEvent, $currentEvent, $unlockCondition)
                || ! GamificationEventUtil::areRequireConditionTrue($gamificationEvent, $unlockCondition)) {
                continue;
            }

            $this->giveGiftToTheUser($gamificationEvent, $currentEvent, $unlockCondition);
        }
    }

    private function giftAlreadyGivenToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, GiftUnlockCondition $unlockCondition): bool
    {
        return UserGift::query()
            ->where('user_id', '=', GamificationEventUtil::getTargetUserId($gamificationEvent, $currentEvent, $unlockCondition))
            ->where('unlock_condition_id', '=', $unlockCondition->id)
            ->where('gift_id', '=', $unlockCondition->gift_id)
            ->exists();
    }

    private function giveGiftToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, GiftUnlockCondition $unlockCondition): void
    {
        $userGift = new UserGift;
        $userGift->user_id = GamificationEventUtil::getTargetUserId($gamificationEvent, $currentEvent, $unlockCondition);
        $userGift->unlock_condition_id = $unlockCondition->id;
        $userGift->gift_id = $unlockCondition->gift_id;
        $userGift->save();

        event(new GiftUnlockedForUser($userGift, $userGift->user));
    }

    private function getUnlockConditionsForCurrentEvent(Event $currentEvent): array|Collection
    {
        return GiftUnlockCondition::query()
            ->whereHas('event', function (Builder $query) use ($currentEvent) {
                $query->where('id', '=', $currentEvent->id);
            })
            ->whereDate('expired_at', '>', now())
            ->orderByDesc('priority')
            ->get();
    }

    private function getEvent($gamificationEventName): null|Event
    {
        return Event::query()
            ->where('event', '=', $gamificationEventName)
            ->first();
    }
}
