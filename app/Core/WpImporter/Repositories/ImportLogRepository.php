<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Entities\ImportLog;
use Prettus\Repository\Eloquent\BaseRepository;

class ImportLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'site_id' => '=',
		'resource_id' => '=',
		'resource_type' => 'like',
	];

    public function model()
    {
        return ImportLog::class;
    }
}
