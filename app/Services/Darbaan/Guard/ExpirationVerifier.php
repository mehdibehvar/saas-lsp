<?php

namespace App\Services\Darbaan\Guard;

use App\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use Core\User\Entities\User;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Enums\EnrollmentType;

class ExpirationVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if ($enrollment->type->is(EnrollmentType::Paid) && $enrollment->isExpired()) {
            throw CouldNotAccessProductItem::causeOfEnrollmentIsExpired();
        }
        return parent::verify($user, $item, $enrollment);
    }
}
