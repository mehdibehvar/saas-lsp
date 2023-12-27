<?php

namespace App\Modules\Marketing\PageEditor\Repositories;

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use Prettus\Repository\Eloquent\BaseRepository;

class PageMetaRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'route_name' => 'like',
		'meta_key' => 'like',
		'meta_type' => 'in',
		'meta_value' => 'like',
		'created_by' => '=',
	];

    public function model()
    {
        return PageMeta::class;
    }
}
