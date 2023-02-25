<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Enrollment\Enums\SubscriptionType;
use App\Modules\LMS\Product\Entities\ProductItem;

class EnrollmentVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Subscription $subscription): bool
    {
        if ($this->isAuthorizedEnrollment($subscription)) {
            return true;
        }
        return parent::verify($user, $item, $subscription);
    }

    private function isAuthorizedEnrollment(Subscription $subscription): bool
    {
        return $subscription->type == SubscriptionType::Free ||
            $subscription->type == SubscriptionType::Gift;
    }
}
