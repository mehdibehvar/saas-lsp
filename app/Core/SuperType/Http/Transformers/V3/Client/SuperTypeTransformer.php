<?php

namespace App\Core\SuperType\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class SuperTypeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'creator_id',
		'entity_type',
		'name_en',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'creator_id',
		'entity_type',
		'name_en',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'creator_id',
		'entity_type',
		'name_en',
	];*/

    public function includeCreator(SuperType $superType): Item
    {
        $creator = $superType->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

}
