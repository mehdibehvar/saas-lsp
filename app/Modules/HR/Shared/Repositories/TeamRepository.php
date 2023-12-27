<?php

namespace App\Modules\HR\Shared\Repositories;

use App\Modules\HR\Shared\Entities\Team;
use Prettus\Repository\Eloquent\BaseRepository;

class TeamRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name_fa' => 'like',
		'name_en' => 'like',
		'manger_id' => '=',
	];

    public function model()
    {
        return Team::class;
    }
}
