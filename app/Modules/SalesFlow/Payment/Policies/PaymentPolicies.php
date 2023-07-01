<?php

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop PaymentPolicies.
class PaymentPolicies
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }
}
