<?php

namespace App\Modules\Marketing\PromotionPosition\Repositories;

use App\Modules\Marketing\PromotionPosition\Entities\BannerPositionSlides;
use App\Repositories\BaseRepository;

class BannerPositionSlidesRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'banner_position_id' => '=',
		'is_active' => 'like',
	];

    public function model(): string
    {
        return BannerPositionSlides::class;
    }
}
