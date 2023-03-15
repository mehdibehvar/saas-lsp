<?php

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Gateway;

// TODO: develop GatewayPolicies.
class GatewayPolicies
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Gateway $gateway): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Gateway $gateway): AccessResponse
    {
        return AccessResponse::allow();
    }
}
