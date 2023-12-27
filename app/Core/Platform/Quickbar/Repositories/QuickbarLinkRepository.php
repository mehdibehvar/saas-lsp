<?php

namespace App\Core\Platform\Quickbar\Repositories;

use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use Prettus\Repository\Eloquent\BaseRepository;

class QuickbarLinkRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'icon_class' => 'like',
		'url' => 'like',
		'order' => 'like',
		'is_active' => 'like',
		'is_global' => 'like',
		'is_custom_link' => 'like',
		'is_external' => 'like',
	];

    public function model()
    {
        return QuickbarLink::class;
    }
}
