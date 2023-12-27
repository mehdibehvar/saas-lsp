<?php

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Entities\NotificationMessage;
use Prettus\Repository\Eloquent\BaseRepository;

class NotificationMessageRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'event_id' => '=',
		'title' => 'like',
		'user_id_column' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return NotificationMessage::class;
    }
}
