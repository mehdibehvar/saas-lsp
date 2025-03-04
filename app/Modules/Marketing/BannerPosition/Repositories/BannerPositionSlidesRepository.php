<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Repositories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Repositories\BaseRepository;

class BannerPositionSlidesRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'title' => 'like',
        'subtitle' => 'like',
        'banner_position_id' => '=',
        'is_active' => '=',
        'bannerPosition.slug' => '=',
        'starts_at' => 'like',
        'ends_at' => 'like',
    ];

    public function model(): string
    {
        return BannerPositionSlides::class;
    }
}
