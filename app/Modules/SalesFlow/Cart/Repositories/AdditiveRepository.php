<?php

namespace App\Modules\SalesFlow\Cart\Repositories;

use App\Modules\SalesFlow\Cart\Entities\Additive;
use Prettus\Repository\Eloquent\BaseRepository;

class AdditiveRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'cart_item_id' => '=',
		'data' => 'like',
	];

    public function model()
    {
        return Additive::class;
    }
}
