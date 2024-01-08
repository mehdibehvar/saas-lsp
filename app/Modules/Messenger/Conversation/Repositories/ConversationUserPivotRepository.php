<?php

namespace App\Modules\Messenger\Conversation\Repositories;

use App\Modules\Messenger\Conversation\Entities\ConversationUserPivot;
use App\Repositories\BaseRepository;

class ConversationUserPivotRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'status' => 'in',
	];

    public function model()
    {
        return ConversationUserPivot::class;
    }
}
