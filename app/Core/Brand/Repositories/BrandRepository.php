<?php

namespace App\Core\Brand\Repositories;

use App\Core\Brand\Entities\Brand;
use App\Repositories\BaseRepository;

class BrandRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'name_fa' => 'like',
		'name_en' => 'like',
		'is_main' => 'like',
		'order' => 'like',
	];

    public function model()
    {
        return Brand::class;
    }
}
