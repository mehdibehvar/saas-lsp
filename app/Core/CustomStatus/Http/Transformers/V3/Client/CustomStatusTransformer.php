<?php

namespace App\Core\CustomStatus\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\CustomStatus\Entities\CustomStatus;

class CustomStatusTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'entity_type',
		'name_en',
		'position',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'entity_type',
		'name_en',
		'position',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'entity_type',
		'name_en',
		'position',
	];*/


}
