<?php

namespace App\Services\Darbaan\Guard;


use Core\User\Entities\User;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\ProductItem;

class TeacherVerifier extends Verifier
{
    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if ($item->product->teacher_id === $user->id) {
            return true;
        }
        return parent::verify($user, $item, $enrollment);
    }
}
