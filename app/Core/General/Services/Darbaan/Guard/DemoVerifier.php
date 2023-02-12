<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\General\Services\Darbaan\Exceptions\Business\CouldNotAccessProductItem;
use App\Core\User\Entities\User;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\ProductItem;
use App\Modules\LMS\Enums\EnrollmentType;

class DemoVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if ($enrollment->type->is(EnrollmentType::Demo) && $item->order > $item->product->demo_items) {
            throw CouldNotAccessProductItem::causeOfOutOfDemoItems();
        }
        return parent::verify($user, $item, $enrollment);
    }
}
