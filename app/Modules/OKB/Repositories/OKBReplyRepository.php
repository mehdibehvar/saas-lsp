<?php

namespace App\Modules\OKB\Repositories;

use App\Modules\OKB\Entities\OKBReply;
use Prettus\Repository\Eloquent\BaseRepository;

class OKBReplyRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'replier_id' => '=',
		'okb_topic_id' => '=',
		'content' => 'like',
		'likes' => 'like',
	];

    public function model()
    {
        return OKBReply::class;
    }
}
