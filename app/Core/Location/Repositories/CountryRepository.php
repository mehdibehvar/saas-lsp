<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Country;
use Prettus\Repository\Eloquent\BaseRepository;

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
