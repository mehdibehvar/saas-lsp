<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Enrollment\Enums\SubscriptionType;
use App\Modules\LMS\Product\Entities\ProductItem;

class ExpirationVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Subscription $subscription): bool
    {
        if ($subscription->type == SubscriptionType::Paid && $subscription->isExpired()) {
            throw CouldNotAccessProductItem::causeOfEnrollmentIsExpired();
        }
        return parent::verify($user, $item, $subscription);
    }
}
