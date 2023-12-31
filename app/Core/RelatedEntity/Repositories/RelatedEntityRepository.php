<?php

namespace App\Core\RelatedEntity\Repositories;

use App\Core\RelatedEntity\Entities\RelatedEntity;
use Prettus\Repository\Eloquent\BaseRepository;

class RelatedEntityRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
	];

    public function model()
    {
        return RelatedEntity::class;
    }
}
