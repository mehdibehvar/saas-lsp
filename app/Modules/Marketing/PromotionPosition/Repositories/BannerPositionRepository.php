<?php

namespace App\Modules\Marketing\PromotionPosition\Repositories;

use App\Modules\Marketing\PromotionPosition\Entities\BannerPosition;
use App\Repositories\BaseRepository;

class BannerPositionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'container' => 'in',
		'banner_type' => 'in',
		'name_fa' => 'like',
		'name_en' => 'like',
	];

    public function model(): string
    {
        return BannerPosition::class;
    }
}
