<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\UserRequest;
use App\Repositories\BaseRepository;

class UserRequestRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'like',
		'user_id' => '=',
		'status' => 'like',
	];

    public function model()
    {
        return UserRequest::class;
    }
}
