<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use ProductItem;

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
