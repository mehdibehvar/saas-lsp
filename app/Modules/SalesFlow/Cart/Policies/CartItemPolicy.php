<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

class CartItemPolicy
{
    public function delete(User $user, CartItem $cartItem)
    {
        return $cartItem->cart->user_id == $user->id ?
            AccessResponse::allow() :
            AccessResponse::deny('شما مجاز به حذف این آیتم نیستید!');
    }
}
