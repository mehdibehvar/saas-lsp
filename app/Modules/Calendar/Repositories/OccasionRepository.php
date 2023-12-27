<?php

namespace App\Modules\Calendar\Repositories;

use App\Modules\Calendar\Entities\Occasion;
use Prettus\Repository\Eloquent\BaseRepository;

class OccasionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'type' => 'in',
		'days_before_notification' => 'like',
		'date' => 'like',
	];

    public function model()
    {
        return Occasion::class;
    }
}
