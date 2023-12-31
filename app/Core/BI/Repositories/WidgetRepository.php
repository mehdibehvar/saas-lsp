<?php

namespace App\Core\BI\Repositories;

use App\Core\BI\Entities\Widget;
use Prettus\Repository\Eloquent\BaseRepository;

class WidgetRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'title' => 'like',
		'required_modules' => 'like',
		'order' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return Widget::class;
    }
}
