<?php

namespace App\Modules\LMS\QC\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\QC\Entities\Note;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class NoteTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'owner',
		'product',
		'productItem',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'item_id',
		'second',
		'note',
		'vote_sum',
		'shared',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'item_id',
		'second',
		'note',
		'vote_sum',
		'shared',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'item_id',
		'second',
		'note',
		'vote_sum',
		'shared',
	];*/

    public function includeOwner(Note $note): Item
    {
        $owner = $note->owner;

        return $this->item($owner, new SafeUserTransformer($this->request), 'owner');
    }

    public function includeProduct(Note $note): Item
    {
        $product = $note->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }

    public function includeProductItem(Note $note): Item
    {
        $productItem = $note->productItem;

        return $this->item($productItem, new ProductItemTransformer($this->request), 'productItem');
    }

}
