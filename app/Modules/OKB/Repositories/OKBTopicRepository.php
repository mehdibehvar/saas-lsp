<?php

namespace App\Modules\OKB\Repositories;

use App\Modules\OKB\Entities\OKBTopic;
use Prettus\Repository\Eloquent\BaseRepository;

class OKBTopicRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'creator_id' => '=',
		'super_type_id' => '=',
		'title' => 'like',
		'content' => 'like',
		'is_public' => 'like',
		'views' => 'like',
		'likes' => 'like',
	];

    public function model()
    {
        return OKBTopic::class;
    }
}
