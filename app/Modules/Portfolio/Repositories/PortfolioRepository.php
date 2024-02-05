<?php

namespace App\Modules\Portfolio\Repositories;

use App\Modules\Portfolio\Entities\Portfolio;
use App\Repositories\BaseRepository;

class PortfolioRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'status' => 'like',
		'name' => 'like',
		'start_date' => 'like',
		'end_date' => 'like',
		'url' => 'like',
		'description' => 'like',
		'thumbnail_uri' => 'like',
		'video_uri' => 'like',
		'progress_percent' => 'like',
		'brand_id' => '=',
	];

    public function model()
    {
        return Portfolio::class;
    }
}
