<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\ProductItem;
use App\Modules\LMS\Enums\EnrollmentType;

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
