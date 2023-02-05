<?php

namespace App\Services\Darbaan\Guard;

use App\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use Core\User\Entities\User;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Enums\EnrollmentType;

class AccessPercentVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if ($this->itemAccessPercent($item) > $enrollment->access_percent && $enrollment->type->is(EnrollmentType::Paid)) {
            throw CouldNotAccessProductItem::causeOfOutOfAccessPercentBecauseOfInstallments();
        }

        return parent::verify($user, $item, $enrollment);
    }

    private function itemAccessPercent(ProductItem $item): int
    {
        $lastItemOrderPosition = $item->product->lastItemOrderPosition();
        return intval(round(($item->order / $lastItemOrderPosition) * 100));
    }
}
