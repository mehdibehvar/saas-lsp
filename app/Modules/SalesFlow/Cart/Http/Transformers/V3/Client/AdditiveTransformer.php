<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Cart\Entities\Additive;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartItemTransformer;

class AdditiveTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'cartItem',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'cart_item_id',
		'data',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'cart_item_id',
		'data',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'cart_item_id',
		'data',
	];*/

    public function includeCartItem(Additive $additive): Item
    {
        $cartItem = $additive->cartItem;

        return $this->item($cartItem, new CartItemTransformer($this->request), 'cartItem');
    }

}
