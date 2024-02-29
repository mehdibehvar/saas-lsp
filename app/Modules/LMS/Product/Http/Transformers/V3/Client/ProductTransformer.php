<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Admin\CampaignTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CouponTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\CommunityTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DateTimeTransformer;
use App\Transformers\DurationTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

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
        'attachments',
        'primaryCampaign',
    ];

    protected array $defaultWithCounts = [
        'publishedItemsExceptChapterAndHeading',
    ];

    protected array $additionalFields = [
        'landing_logo',
    ];

    protected array $fieldsTransformer = [
        'attachment_duration_sum' => DurationTransformer::class,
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

    public function includeAttachments(Product $product): Collection
    {
        $attachments = $product->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includePrimaryCampaign(Product $product): Item
    {
        $primaryCampaign = $product->primaryCampaign;

        return $this->item($primaryCampaign, new CouponTransformer($this->request), 'primaryCampaign');
    }

    public function addLandingLogo(): ?string
    {
        return setting('logo_url');
    }
}
