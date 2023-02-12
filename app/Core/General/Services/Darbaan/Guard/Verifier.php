<?php

namespace App\Core\General\Services\Darbaan\Guard;


use App\Core\User\Entities\User;
use Enrollment;
use ProductItem;

abstract class Verifier
{
    private ?Verifier $nextVerifier;

    /**
     * @param Verifier|null $nextVerifier
     */
    public function __construct(?Verifier $nextVerifier = null)
    {
        $this->nextVerifier = $nextVerifier;
    }

    public function verify(User $user, ProductItem $item, Enrollment $enrollment): bool
    {
        if (!$this->nextVerifier) {
            return true;
        }
        return $this->nextVerifier->verify($user, $item, $enrollment);
    }

}
