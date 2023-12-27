<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Province;
use Prettus\Repository\Eloquent\BaseRepository;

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
