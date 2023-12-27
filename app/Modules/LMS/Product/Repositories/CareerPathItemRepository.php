<?php

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\CareerPathItem;
use Prettus\Repository\Eloquent\BaseRepository;

class CareerPathItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'career_path_id' => '=',
		'item_type' => 'like',
		'item_id' => '=',
		'ord' => '=',
	];

    public function model()
    {
        return CareerPathItem::class;
    }
}
