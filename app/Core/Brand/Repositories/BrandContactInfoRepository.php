<?php

namespace App\Core\Brand\Repositories;

use App\Core\Brand\Entities\BrandContactInfo;
use App\Repositories\BaseRepository;

class BrandContactInfoRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'like',
		'title' => 'like',
		'order' => 'like',
		'brand_id' => '=',
	];

    public function model()
    {
        return BrandContactInfo::class;
    }
}
