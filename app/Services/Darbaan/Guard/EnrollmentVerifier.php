<?php

namespace App\Services\Darbaan\Guard;


use Core\User\Entities\User;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Enums\EnrollmentType;

class EnrollmentVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if ($this->isAuthorizedEnrollment($enrollment)) {
            return true;
        }
        return parent::verify($user, $item, $enrollment);
    }

    private function isAuthorizedEnrollment(Enrollment $enrollment): bool
    {
        return $enrollment->type->is(EnrollmentType::Free) ||
            $enrollment->type->is(EnrollmentType::Gift);
    }
}
