<?php

namespace App\Modules\Marketing\PromotionPosition\Repositories;

use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Repositories\BaseRepository;

class BannerContentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'promotion_position_id' => '=',
		'is_active' => 'like',
	];

    public function model()
    {
        return BannerContent::class;
    }
}
