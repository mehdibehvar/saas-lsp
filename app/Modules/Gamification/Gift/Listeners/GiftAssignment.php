<?php

namespace App\Modules\Gamification\Gift\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Entities\UserGift;
use App\Modules\Gamification\Gift\Events\GiftUnlockedForUser;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\Gamification\Unit\Enums\UserUnitType;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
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
                || $this->isRejectByRequireCondition($gamificationEvent, $unlockCondition)) {
                continue;
            }

            $this->giveGiftToTheUser($gamificationEvent, $currentEvent, $unlockCondition);
        }
    }

    private function isRejectByRequireCondition(GamificationEvent $gamificationEvent, GiftUnlockCondition $unlockCondition): bool
    {
        $requiredConditions = $gamificationEvent::requiredConditions();
        $conditions = $unlockCondition->condition;
        if (! $conditions || empty($conditions)) {
            return false;
        }

        foreach ($requiredConditions as $key => $requiredCondition) {
            if (! isset($conditions[$key])) {
                continue;
            }
            $callback = $requiredCondition['callback'];
            if (! is_callable($callback)) {
                continue;
            }
            if (! $callback($gamificationEvent, $conditions)) {
                return true;
            }
        }

        return false;
    }

    private function giftAlreadyGivenToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, GiftUnlockCondition $unlockCondition): bool
    {
        $userIdColumn = $unlockCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        return UserGift::query()
            ->where('user_id', '=', $gamificationEvent->$varName->$column)
            ->where('unlock_condition_id', '=', $unlockCondition->id)
            ->where('gift_id', '=', $unlockCondition->gift_id)
            ->exists();
    }

    private function giveGiftToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, GiftUnlockCondition $unlockCondition): void
    {
        $userIdColumn = $unlockCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        $userGift = new UserGift;
        $userGift->user_id = $gamificationEvent->$varName->$column;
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
