<?php

namespace App\Core\General\Services\Darbaan\Guard;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Product\Entities\ProductItem;

class TeacherVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Subscription $subscription): bool
    {
        if ($item->product->teacher_id === $user->id) {
            return true;
        }
        return parent::verify($user, $item, $subscription);
    }
}
