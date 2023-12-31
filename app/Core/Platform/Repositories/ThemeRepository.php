<?php

namespace App\Core\Platform\Repositories;

use App\Core\Platform\Entities\Theme;
use Prettus\Repository\Eloquent\BaseRepository;

class ThemeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'mode' => 'in',
		'name_en' => 'like',
		'name_fa' => 'like',
		'variables' => 'like',
		'is_current' => 'like',
		'version' => 'like',
	];

    public function model()
    {
        return Theme::class;
    }
}
