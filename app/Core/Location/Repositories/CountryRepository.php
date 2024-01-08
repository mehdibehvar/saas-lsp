<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Country;
use App\Repositories\BaseRepository;

class CountryRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
	];

    public function model()
    {
        return Country::class;
    }
}
