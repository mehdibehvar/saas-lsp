<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Repositories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Repositories\BaseRepository;

class BannerPositionRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'slug' => 'like',
        'banner_type' => 'in',
        'name_fa' => 'like',
    ];

    public function model(): string
    {
        return BannerPosition::class;
    }
}
