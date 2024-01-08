<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Province;
use App\Repositories\BaseRepository;

class ProvinceRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name' => 'like',
	];

    public function model()
    {
        return Province::class;
    }
}
