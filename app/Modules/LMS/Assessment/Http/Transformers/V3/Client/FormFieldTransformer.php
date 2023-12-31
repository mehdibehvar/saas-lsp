<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\FormField;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class FormFieldTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'item',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'item_id',
		'type',
		'name',
		'title',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'item_id',
		'type',
		'name',
		'title',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'item_id',
		'type',
		'name',
		'title',
	];*/

    public function includeItem(FormField $formField): Item
    {
        $item = $formField->item;

        return $this->item($item, new ProductItemTransformer($this->request), 'item');
    }

}
