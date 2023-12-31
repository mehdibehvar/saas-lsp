<?php

namespace App\Modules\Messenger\Conversation\Repositories;

use App\Modules\Messenger\Conversation\Entities\Conversation;
use Prettus\Repository\Eloquent\BaseRepository;

class ConversationRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name' => 'like',
		'type' => 'in',
	];

    public function model()
    {
        return Conversation::class;
    }
}
