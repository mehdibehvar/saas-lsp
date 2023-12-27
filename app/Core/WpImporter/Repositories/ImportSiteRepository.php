<?php

namespace App\Core\WpImporter\Repositories;

use App\Core\WpImporter\Entities\ImportSite;
use Prettus\Repository\Eloquent\BaseRepository;

class ImportSiteRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'site_url' => 'like',
		'api_key' => 'like',
	];

    public function model()
    {
        return ImportSite::class;
    }
}
