<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Enrollment\Enums\SubscriptionType;
use App\Modules\LMS\Product\Entities\ProductItem;

class AccessPercentVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Subscription $subscription): bool
    {
        if ($this->itemAccessPercent($item) > $subscription->access_percent && $subscription->type == SubscriptionType::Paid) {
            throw CouldNotAccessProductItem::causeOfOutOfAccessPercentBecauseOfInstallments();
        }

        return parent::verify($user, $item, $subscription);
    }

    private function itemAccessPercent(ProductItem $item): int
    {
        $lastItemOrderPosition = $item->product->lastItemOrderPosition();
        return intval(round(($item->order / $lastItemOrderPosition) * 100));
    }
}
