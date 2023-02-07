<?php

namespace App\Services\Darbaan\Guard;

use App\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use Core\User\Entities\User;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\ProductItem;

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
