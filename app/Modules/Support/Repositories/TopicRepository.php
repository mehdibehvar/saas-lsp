<?php

namespace App\Modules\Support\Repositories;

use App\Modules\Support\Entities\Topic;
use Prettus\Repository\Eloquent\BaseRepository;

class TopicRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'creator_id' => '=',
		'section' => 'like',
		'hide_in_community' => 'like',
		'title' => 'like',
		'content' => 'like',
		'status' => 'like',
		'views' => 'like',
		'likes' => 'like',
		'reply_count' => 'like',
		'is_anonymous' => 'in',
	];

    public function model()
    {
        return Topic::class;
    }
}
