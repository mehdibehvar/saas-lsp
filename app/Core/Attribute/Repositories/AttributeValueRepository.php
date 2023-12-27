<?php

namespace App\Core\Attribute\Repositories;

use App\Core\Attribute\Entities\AttributeValue;
use Prettus\Repository\Eloquent\BaseRepository;

class AttributeValueRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'attribute_id' => '=',
		'value_fa' => 'like',
	];

    public function model()
    {
        return AttributeValue::class;
    }
}
