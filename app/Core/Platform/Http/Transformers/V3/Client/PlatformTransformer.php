<?php

namespace App\Core\Platform\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Http\Transformers\V3\Client\PlatformTransformer;

class PlatformTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'parent',
		'children',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'slug',
		'name_en',
		'name_fa',
		'namespace',
		'is_active',
		'is_expanded',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'slug',
		'name_en',
		'name_fa',
		'namespace',
		'is_active',
		'is_expanded',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'slug',
		'name_en',
		'name_fa',
		'namespace',
		'is_active',
		'is_expanded',
		'created_at',
		'updated_at',
	];*/

    public function includeParent(Platform $platform): Item
    {
        $parent = $platform->parent;

        return $this->item($parent, new PlatformTransformer($this->request), 'parent');
    }
    public function includeChildren(Platform $platform): Collection
    {
        $children = $platform->children;

        return $this->collection($children, new PlatformTransformer($this->request), 'children');
    }

}
