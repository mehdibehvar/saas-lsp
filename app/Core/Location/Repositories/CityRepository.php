<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\City;
use Prettus\Repository\Eloquent\BaseRepository;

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
