<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\City;
use App\Repositories\BaseRepository;

class CityRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name' => 'like',
	];

    public function model()
    {
        return City::class;
    }
}
