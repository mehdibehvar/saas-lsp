<?php

namespace App\Modules\Gamification\Unit\Repositories;

use App\Modules\Gamification\Unit\Entities\Unit;
use Prettus\Repository\Eloquent\BaseRepository;

class UnitRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'in',
		'name_en' => 'like',
		'name_fa' => 'like',
		'price' => 'like',
		'is_buyable' => 'like',
		'is_cashable' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return Unit::class;
    }
}
