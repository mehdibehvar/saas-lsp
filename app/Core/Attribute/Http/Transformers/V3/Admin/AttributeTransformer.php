<?php

namespace App\Core\Attribute\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Http\Transformers\V3\Admin\AttributeValueTransformer;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;

class AttributeTransformer extends BaseTransformer
{

    protected array $defaultIncludes = [
        'values',
        'categories',
        'value',
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name_fa',
		'is_filterable',
		'is_active',
		'is_important',
		'is_effective_in_price',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name_fa',
		'is_filterable',
		'is_active',
		'is_important',
		'is_effective_in_price',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name_fa',
		'is_filterable',
		'is_active',
		'is_important',
		'is_effective_in_price',
	];*/

    public function includeValues(Attribute $attribute): Collection
    {
        $values = $attribute->values;

        return $this->collection($values, new AttributeValueTransformer($this->request), 'values');
    }

    public function includeCategories(Attribute $attribute): Collection
    {
        $categories = $attribute->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeValue(Attribute $attribute): Item
    {
        $value = $attribute->value;

        return $this->item($value, new AttributeValueTransformer($this->request), 'value');
    }

}
