<?php

namespace App\Modules\Gamification\Gift\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Entities\UserGift;
use App\Modules\Gamification\Gift\Enums\GiftType;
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
        $gift = $unlockCondition->gift;

        $payload = $gift->gift_meta;
        if ($gift->gift_type == GiftType::COUPON) {
            // TODO: Generate Coupon code.
            $amount = $gift->gift_meta['amount'];
            $minimumSpent = $gift->gift_meta['minimum_spent'];
            $expires_hours = $gift->gift_meta['expires_hours'];
            $payload = array_merge($payload, ['coupon' => "coupon_$amount", 'coupon_id' => rand(1, 2500)]);
        }

        $userGift = new UserGift;
        $userGift->user_id = GamificationEventUtil::getTargetUserId($gamificationEvent, $currentEvent, $unlockCondition);
        $userGift->unlock_condition_id = $unlockCondition->id;
        $userGift->gift_id = $gift->id;
        $userGift->payload = $payload;
        $userGift->save();

        event(new GiftUnlockedForUser($userGift, $userGift->user));
    }

    private function getUnlockConditionsForCurrentEvent(Event $currentEvent): array|Collection
    {
        return GiftUnlockCondition::query()
            ->whereHas('event', function (Builder $query) use ($currentEvent) {
                $query->where('id', '=', $currentEvent->id);
            })
            ->whereHas('gift', function (Builder $query) {
                $query->where('is_active', '=', 1);
            })
            ->whereDate('expires_at', '>', now())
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
