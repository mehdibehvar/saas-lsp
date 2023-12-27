<?php

namespace App\Core\Attribute\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Attribute\Entities\AttributeValue;
use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;

class AttributeValueTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'filter',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'attribute_id',
		'value_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'attribute_id',
		'value_fa',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'attribute_id',
		'value_fa',
	];*/

    public function includeFilter(AttributeValue $attributeValue): Item
    {
        $filter = $attributeValue->filter;

        return $this->item($filter, new AttributeTransformer($this->request), 'filter');
    }

}
