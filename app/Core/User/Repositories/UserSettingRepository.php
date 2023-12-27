<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\UserSetting;
use Prettus\Repository\Eloquent\BaseRepository;

class UserSettingRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'meta_key' => 'like',
		'meta_value' => 'like',
		'type' => 'like',
	];

    public function model()
    {
        return UserSetting::class;
    }
}
