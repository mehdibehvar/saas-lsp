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
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\FormFieldTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\QuestionTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentLogTransformer;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\NoteTransformer;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\ReviewTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class ProductItemTransformer extends BaseTransformer
{
    public ?ProductItemLockService $productItemLockService = null;

    protected array $additionalFields = [
        'locked',
    ];

    protected array $availableIncludes = [
        'product',
        'notes',
        'topics',
        'reviews',
        'items',
        'publishedItems',
        'parent',
        'log',
        'enrollmentLog',
        'rootItem',
        'kataQuestion',
        'fields',
        'children',
        'publishedChildren',
        'attachments',
    ];

    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformMany = [
     * 'id',
     * 'product_id',
     * 'type',
     * 'title',
     * 'is_demo',
     * 'is_wrapper',
     * 'order',
     * 'creator_id',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformOne = [
     * 'id',
     * 'product_id',
     * 'type',
     * 'title',
     * 'is_demo',
     * 'is_wrapper',
     * 'order',
     * 'creator_id',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $blackListFields = [
     * 'id',
     * 'product_id',
     * 'type',
     * 'title',
     * 'is_demo',
     * 'is_wrapper',
     * 'order',
     * 'creator_id',
     * ];*/
    public function includeProduct(ProductItem $productItem): Item
    {
        $product = $productItem->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }

    public function includeNotes(ProductItem $productItem): Collection
    {
        $notes = $productItem->notes;

        return $this->collection($notes, new NoteTransformer($this->request), 'notes');
    }

    public function includeTopics(ProductItem $productItem): Collection
    {
        $topics = $productItem->topics;

        return $this->collection($topics, new TopicTransformer($this->request), 'topics');
    }

    public function includeReviews(ProductItem $productItem): Collection
    {
        $reviews = $productItem->reviews;

        return $this->collection($reviews, new ReviewTransformer($this->request), 'reviews');
    }

    public function includeItems(ProductItem $productItem): Collection
    {
        $items = $productItem->items;

        return $this->collection($items, new self($this->request), 'items');
    }

    public function includePublishedItems(ProductItem $productItem): Collection
    {
        $publishedItems = $productItem->publishedItems;

        return $this->collection($publishedItems, new self($this->request), 'publishedItems');
    }

    public function includeParent(ProductItem $productItem): Item
    {
        $parent = $productItem->parent;

        return $this->item($parent, new self($this->request), 'parent');
    }

    public function includeLog(ProductItem $productItem): Item
    {
        $log = $productItem->log;

        return $this->item($log, new EnrollmentLogTransformer($this->request), 'log');
    }

    public function includeEnrollmentLog(ProductItem $productItem): Item
    {
        $enrollmentLog = $productItem->enrollmentLog;

        return $this->item($enrollmentLog, new EnrollmentLogTransformer($this->request), 'enrollmentLog');
    }

    public function includeRootItem(ProductItem $productItem): Item
    {
        $rootItem = $productItem->rootItem;

        return $this->item($rootItem, new self($this->request), 'rootItem');
    }

    public function includeKataQuestion(ProductItem $productItem): Item
    {
        $kataQuestion = $productItem->kataQuestion;

        return $this->item($kataQuestion, new QuestionTransformer($this->request), 'kataQuestion');
    }

    public function includeFields(ProductItem $productItem): Collection
    {
        $fields = $productItem->fields;

        return $this->collection($fields, new FormFieldTransformer($this->request), 'fields');
    }

    public function includeChildren(ProductItem $productItem): Collection
    {
        $children = $productItem->children;

        return $this->collection($children, new self($this->request), 'children');
    }

    public function includePublishedChildren(ProductItem $productItem): Collection
    {
        $publishedChildren = $productItem->publishedChildren;

        return $this->collection($publishedChildren, new self($this->request), 'publishedChildren');
    }

    public function includeAttachments(ProductItem $productItem): Collection
    {
        $attachments = $productItem->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function addLocked($model)
    {
        return $this->productItemLockService && $this->productItemLockService->isLock($model);
    }
}
