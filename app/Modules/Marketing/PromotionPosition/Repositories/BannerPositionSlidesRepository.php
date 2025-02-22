<?php

namespace App\Modules\Marketing\PromotionPosition\Repositories;

use App\Modules\Marketing\PromotionPosition\Entities\BannerPositionSlides;
use App\Repositories\BaseRepository;

class BannerPositionSlidesRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
        'title' => 'like',
        'subtitle' => 'like',
		'banner_position_id' => '=',
		'is_active' => '=',
	];

    public function model(): string
    {
        return BannerPositionSlides::class;
    }
}
