<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use Enrollment;
use ProductItem;

class ActivationVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if (!$enrollment->isActive()) {
            throw CouldNotAccessProductItem::causeOfEnrollmentIsNotActive();
        }
        return parent::verify($user, $item, $enrollment);
    }
}
