<?php

namespace App\Core\CustomStatus\Repositories;

use App\Core\CustomStatus\Entities\CustomStatus;
use Prettus\Repository\Eloquent\BaseRepository;

class CustomStatusRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'entity_type' => 'like',
		'name_en' => 'like',
		'position' => 'in',
	];

    public function model()
    {
        return CustomStatus::class;
    }
}
