<?php

namespace App\Modules\SalesFlow\Cart\Repositories;

use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Repositories\BaseRepository;

class CartItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'cart_id' => '=',
        'price' => 'like',
        'final_price' => 'like',
        'quantity' => 'like',
    ];

    public function model()
    {
        return CartItem::class;
    }
}
