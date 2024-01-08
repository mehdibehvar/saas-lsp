<?php

namespace App\Modules\Marketing\UtmLog\Repositories;

use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Repositories\BaseRepository;

class UtmLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
	];

    public function model()
    {
        return UtmLog::class;
    }
}
