<?php

namespace App\Modules\Marketing\PromotionPosition\Repositories;

use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Repositories\BaseRepository;

class PromotionPositionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'container' => 'in',
		'banner_type' => 'in',
		'name_fa' => 'like',
		'name_en' => 'like',
	];

    public function model()
    {
        return PromotionPosition::class;
    }
}
