<?php

namespace App\Modules\Shop\Repositories;

use App\Modules\CMS\Entities\Post;
use App\Modules\Shop\Entities\Order;
use Prettus\Repository\Eloquent\BaseRepository;

class OrderRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'code' => 'like',
        'payment_status' => 'in',
        'current_status_id' => 'in',
    ];

    public function model()
    {
        return Order::class;
    }
}
