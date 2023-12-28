<?php

namespace App\Modules\Support\Repositories;

use App\Modules\Support\Entities\Reply;
use Prettus\Repository\Eloquent\BaseRepository;

class ReplyRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'replier_id' => '=',
		'topic_id' => '=',
		'content' => 'like',
		'is_verified' => 'like',
		'likes' => 'like',
	];

    public function model()
    {
        return Reply::class;
    }
}
