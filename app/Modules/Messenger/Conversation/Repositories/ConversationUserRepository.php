<?php

namespace App\Modules\Messenger\Conversation\Repositories;

use App\Modules\Messenger\Conversation\Entities\ConversationUser;
use App\Repositories\BaseRepository;

class ConversationUserRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'status' => 'in',
	];

    public function model()
    {
        return ConversationUser::class;
    }
}
