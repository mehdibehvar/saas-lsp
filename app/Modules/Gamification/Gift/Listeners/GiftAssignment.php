<?php

namespace App\Modules\Gamification\Gift\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Entities\UserGift;
use App\Modules\Gamification\Gift\Enums\GiftType;
use App\Modules\Gamification\Gift\Events\GiftUnlockedForUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;

class GiftAssignment implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(BusinessEvent $gamificationEvent)
    {
        $currentEvent = $this->getEvent(get_class($gamificationEvent));
        if (! $currentEvent) {
            return;
        }

        $unlockConditions = $this->getUnlockConditionsForCurrentEvent($currentEvent);
        foreach ($unlockConditions as $unlockCondition) {
            $targetUsers = TargetUsers::resolveTargetUsers(
                $gamificationEvent,
                $unlockCondition->user_id_column
            );
            if ($targetUsers->isEmpty()) {
                continue;
            }

            if (! ActionConditions::checkEventConditions($gamificationEvent, $unlockCondition->condition)) {
                continue;
            }

            foreach ($targetUsers as $targetUser) {
                if ($this->giftAlreadyGivenToTheUser($unlockCondition, $targetUser)) {
                    continue;
                }

                $this->giveGiftToTheUser($unlockCondition, $targetUser);
            }
        }
    }

    private function giftAlreadyGivenToTheUser(GiftUnlockCondition $unlockCondition, User $targetUser): bool
    {
        return UserGift::query()
            ->where('user_id', '=', $targetUser->id)
            ->where('unlock_condition_id', '=', $unlockCondition->id)
            ->where('gift_id', '=', $unlockCondition->gift_id)
            ->exists();
    }

    private function giveGiftToTheUser(GiftUnlockCondition $unlockCondition, User $targetUser): void
    {
        $gift = $unlockCondition->gift;

        $payload = $gift->gift_meta;
        if ($gift->gift_type == GiftType::COUPON) {
            // TODO: Generate Coupon code.
            $amount = $gift->gift_meta['amount'];
            $minimumSpent = $gift->gift_meta['minimum_spent'];
            $expires_hours = $gift->gift_meta['expires_hours'];
            $payload = ['coupon_label' => "coupon_$amount", 'coupon_id' => rand(1, 2500), 'coupon_amount' => $amount];
        }

        $userGift = new UserGift;
        $userGift->user_id = $targetUser->id;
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
