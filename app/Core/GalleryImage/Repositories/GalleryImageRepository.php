<?php

namespace App\Core\GalleryImage\Repositories;

use App\Core\GalleryImage\Entities\GalleryImage;
use App\Repositories\BaseRepository;

class GalleryImageRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
		'is_main' => 'like',
	];

    public function model()
    {
        return GalleryImage::class;
    }
}
