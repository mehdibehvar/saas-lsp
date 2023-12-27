<?php

namespace App\Core\Bookmark\Repositories;

use App\Core\Bookmark\Entities\Bookmark;
use Prettus\Repository\Eloquent\BaseRepository;

class BookmarkRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
		'ip' => 'like',
	];

    public function model()
    {
        return Bookmark::class;
    }
}
