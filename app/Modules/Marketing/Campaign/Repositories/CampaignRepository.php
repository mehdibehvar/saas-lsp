<?php

namespace App\Modules\Marketing\Campaign\Repositories;

use App\Modules\Marketing\Campaign\Entities\Campaign;
use Prettus\Repository\Eloquent\BaseRepository;

class CampaignRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'slug' => 'like',
		'landing_url' => 'like',
		'is_active' => 'like',
		'starts_at' => 'like',
		'ends_at' => 'like',
	];

    public function model()
    {
        return Campaign::class;
    }
}
