<?php

namespace App\Modules\Messenger\Message\Repositories;

use App\Modules\Messenger\Message\Entities\Message;
use Prettus\Repository\Eloquent\BaseRepository;

class MessageRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'conversation_id' => '=',
		'type' => 'in',
		'content' => 'like',
		'reply_count' => 'like',
	];

    public function model()
    {
        return Message::class;
    }
}
