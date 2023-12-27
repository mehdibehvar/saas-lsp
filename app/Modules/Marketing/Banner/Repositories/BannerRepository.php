<?php

namespace App\Modules\Marketing\Banner\Repositories;

use App\Modules\Marketing\Banner\Entities\Banner;
use Prettus\Repository\Eloquent\BaseRepository;

class BannerRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'title' => 'like',
		'image' => 'like',
		'url' => 'like',
		'width' => 'like',
		'height' => 'like',
		'is_active' => 'like',
		'starts_at' => 'like',
		'ends_at' => 'like',
	];

    public function model()
    {
        return Banner::class;
    }
}
