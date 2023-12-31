<?php

namespace App\Core\Platform\Repositories;

use App\Core\Platform\Entities\Setting;
use Prettus\Repository\Eloquent\BaseRepository;

class SettingRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'module' => 'like',
		'type' => 'in',
		'key' => 'like',
		'hidden' => 'like',
		'created_at' => 'like',
		'updated_at' => 'like',
	];

    public function model()
    {
        return Setting::class;
    }
}
