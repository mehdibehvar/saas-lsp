<?php

namespace App\Core\Term\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Term\Entities\Term;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Modules\CMS\Http\Transformers\V3\Admin\PostTransformer;
use App\Modules\CMS\Http\Transformers\V3\Admin\HookTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductTransformer;
use App\Core\Attribute\Http\Transformers\V3\Admin\AttributeTransformer;

class TermTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'children',
		'childrenNodes',
		'posts',
		'hooks',
		'products',
		'shopProducts',
		'onSaleShopProducts',
		'attributes',
		'terms',
		'term',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'slug',
		'name_en',
		'name_fa',
		'module',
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
		'module',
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
		'module',
		'created_at',
		'updated_at',
	];*/

    public function includeChildren(Term $term): Collection
    {
        $children = $term->children;

        return $this->collection($children, new TermTransformer($this->request), 'children');
    }
    public function includeChildrenNodes(Term $term): Collection
    {
        $childrenNodes = $term->childrenNodes;

        return $this->collection($childrenNodes, new TermTransformer($this->request), 'childrenNodes');
    }
    public function includePosts(Term $term): Collection
    {
        $posts = $term->posts;

        return $this->collection($posts, new PostTransformer($this->request), 'posts');
    }
    public function includeHooks(Term $term): Collection
    {
        $hooks = $term->hooks;

        return $this->collection($hooks, new HookTransformer($this->request), 'hooks');
    }
    public function includeProducts(Term $term): Collection
    {
        $products = $term->products;

        return $this->collection($products, new ProductTransformer($this->request), 'products');
    }
    public function includeShopProducts(Term $term): Collection
    {
        $shopProducts = $term->shopProducts;

        return $this->collection($shopProducts, new ProductTransformer($this->request), 'shopProducts');
    }
    public function includeOnSaleShopProducts(Term $term): Collection
    {
        $onSaleShopProducts = $term->onSaleShopProducts;

        return $this->collection($onSaleShopProducts, new ProductTransformer($this->request), 'onSaleShopProducts');
    }
    public function includeAttributes(Term $term): Collection
    {
        $attributes = $term->attributes;

        return $this->collection($attributes, new AttributeTransformer($this->request), 'attributes');
    }
    public function includeTerms(Term $term): Collection
    {
        $terms = $term->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }
    public function includeTerm(Term $term): Item
    {
        $term = $term->term;

        return $this->item($term, new TermTransformer($this->request), 'term');
    }

}
