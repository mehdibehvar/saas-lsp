<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;

// TODO: develop CartPolicy.
class CartPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function add(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Cart $cart): AccessResponse
    {
        return AccessResponse::allow();
    }
}
