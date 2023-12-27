<?php

namespace App\Modules\HR\Shared\Repositories;

use App\Modules\HR\Shared\Entities\Position;
use Prettus\Repository\Eloquent\BaseRepository;

class PositionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name_fa' => 'like',
		'name_en' => 'like',
		'is_hiring' => 'like',
		'hidden' => 'like',
		'meta' => 'like',
		'roles' => 'like',
	];

    public function model()
    {
        return Position::class;
    }
}
