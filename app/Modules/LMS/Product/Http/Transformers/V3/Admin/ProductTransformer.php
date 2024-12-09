<?php

namespace App\Modules\LMS\Product\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Services\Tax;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Product\Entities\Product;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Admin\EnrollmentTransformer;
use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Modules\Support\Http\Transformers\V3\Admin\CommunityTransformer;

class ProductTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'publishedItems',
		'terms',
		'items',
		'enrollments',
		'comments',
		'publishedDemoItems',
		'community',
        'media'
	];

    protected array $additionalFields = [
        'tax_value',
        'price_with_tax',
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'age_range',
		'support_type',
		'slug',
		'title',
		'starts_at',
		'category_id',
		'pre_reqs',
		'tags',
		'estimated_time',
		'price',
		'max_discount_percent',
		'status',
		'is_on_sale',
		'required_interview',
		'use_streaming',
		'creator_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'age_range',
		'support_type',
		'slug',
		'title',
		'starts_at',
		'category_id',
		'pre_reqs',
		'tags',
		'estimated_time',
		'price',
		'max_discount_percent',
		'status',
		'is_on_sale',
		'required_interview',
		'use_streaming',
		'creator_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'age_range',
		'support_type',
		'slug',
		'title',
		'starts_at',
		'category_id',
		'pre_reqs',
		'tags',
		'estimated_time',
		'price',
		'max_discount_percent',
		'status',
		'is_on_sale',
		'required_interview',
		'use_streaming',
		'creator_id',
	];*/

    public function includePublishedItems(Product $product): Collection
    {
        $publishedItems = $product->publishedItems;

        return $this->collection($publishedItems, new ProductItemTransformer($this->request), 'publishedItems');
    }

    public function includeTerms(Product $product): Collection
    {
        $terms = $product->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeItems(Product $product): Collection
    {
        $items = $product->items;

        return $this->collection($items, new ProductItemTransformer($this->request), 'items');
    }

    public function includeEnrollments(Product $product): Collection
    {
        $enrollments = $product->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

    public function includeComments(Product $product): Collection
    {
        $comments = $product->comments;

        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }

    public function includePublishedDemoItems(Product $product): Collection
    {
        $publishedDemoItems = $product->publishedDemoItems;

        return $this->collection($publishedDemoItems, new ProductItemTransformer($this->request), 'publishedDemoItems');
    }

    public function includeCommunity(Product $product): Item
    {
        $community = $product->community;

        return $this->item($community, new CommunityTransformer($this->request), 'community');
    }

    public function includeMedia(Product $product): Collection
    {
        $media = $product->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addTaxValue(Product $product): array|Collection
    {
        $priceVat = (new Tax())->getAmountVat($product->price);

        return (new PriceTransformer($this->request))->transform($priceVat);
    }

    public function addPriceWithTax(Product $product): array|Collection
    {
        $priceVat = (new Tax())->getAmountVat($product->price);
        $priceWithTax = $product->price + $priceVat;

        return (new PriceTransformer($this->request))->transform($priceWithTax);
    }

}
