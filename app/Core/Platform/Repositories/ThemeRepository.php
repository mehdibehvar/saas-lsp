<?php

namespace App\Core\Platform\Repositories;

use App\Core\Platform\Entities\Theme;
use App\Repositories\BaseRepository;

class ThemeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'name_en' => 'like',
		'name_fa' => 'like',
		'variables' => 'like',
		'is_active' => '=',
		'version' => 'like',
	];

    public function model()
    {
        return Theme::class;
    }
}
