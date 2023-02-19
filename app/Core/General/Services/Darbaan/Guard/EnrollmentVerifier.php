<?php

namespace App\Core\General\Services\Darbaan\Guard;


use App\Core\User\Entities\User;
use Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use ProductItem;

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
