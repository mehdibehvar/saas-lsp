<?php

namespace App\Modules\SalesFlow\Cart\Repositories;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Repositories\BaseRepository;

class CartRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'user_id' => '=',
        'items_count' => 'like',
        'status' => 'in',
        'source_device' => 'in',
        'ip' => 'like',
    ];

    public function model()
    {
        return Cart::class;
    }
}
