<?php

namespace App\Core\General\Services\Darbaan;

use App\Core\Access\Facades\AccessService;
use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\General\Services\Darbaan\Guard\AccessPercentVerifier;
use App\Core\General\Services\Darbaan\Guard\ActivationVerifier;
use App\Core\General\Services\Darbaan\Guard\DemoVerifier;
use App\Core\General\Services\Darbaan\Guard\EnrollmentVerifier;
use App\Core\General\Services\Darbaan\Guard\ExpirationVerifier;
use App\Core\General\Services\Darbaan\Guard\TeacherVerifier;
use App\Core\General\Services\Darbaan\Guard\Verifier;
use App\Core\User\Entities\User;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\ProductItem;

class DarbaanService
{
    public function verify(int $userId, int $itemId): bool
    {
        $productItem = ProductItem::find($itemId);
        $user = User::find($userId);

        if (AccessService::hasRole('admin')) {
            return true;
        }

        $enrollment = Enrollment::findByUserAndProduct($user->ID, $productItem->product_id);

        if (!$enrollment) {
            throw CouldNotAccessProductItem::causeOfNoEnrollment();
        }

        return $this->buildVerifierChain()->verify($user, $productItem, $enrollment);
    }

    private function buildVerifierChain(): Verifier
    {
        $accessPercentVerifier = new AccessPercentVerifier();
        $demoVerifier = new DemoVerifier($accessPercentVerifier);
        $activationVerifier = new ActivationVerifier($demoVerifier);
        $expirationVerifier = new ExpirationVerifier($activationVerifier);
        $enrollmentVerifier = new EnrollmentVerifier($expirationVerifier);
        return new TeacherVerifier($enrollmentVerifier);
    }

}
