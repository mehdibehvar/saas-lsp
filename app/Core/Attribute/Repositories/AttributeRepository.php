<?php

namespace App\Core\Attribute\Repositories;

use App\Core\Attribute\Entities\Attribute;
use Prettus\Repository\Eloquent\BaseRepository;

class AttributeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name_fa' => 'like',
		'is_filterable' => 'like',
		'is_active' => 'like',
		'is_important' => 'like',
		'is_effective_in_price' => 'like',
	];

    public function model()
    {
        return Attribute::class;
    }
}
