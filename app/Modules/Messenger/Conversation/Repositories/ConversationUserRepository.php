<?php

namespace App\Modules\Messenger\Conversation\Repositories;

use App\Modules\Messenger\Conversation\Entities\ConversationUser;
use Prettus\Repository\Eloquent\BaseRepository;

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
