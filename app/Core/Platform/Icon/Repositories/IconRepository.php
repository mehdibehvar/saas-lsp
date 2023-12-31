<?php

namespace App\Core\Platform\Icon\Repositories;

use App\Core\Platform\Icon\Entities\Icon;
use Prettus\Repository\Eloquent\BaseRepository;

class IconRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'code' => 'like',
		'class' => 'like',
		'use_count' => 'like',
	];

    public function model()
    {
        return Icon::class;
    }
}
