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

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuestionTransformer;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentLogTransformer;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Http\Transformers\V3\ProductItemPayloadTransformer;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\NoteTransformer;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\ReviewTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DurationTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class ProductItemTransformer extends BaseTransformer
{
    public ?ProductItemLockService $productItemLockService = null;
    public ?Enrollment $enrollment = null;

    protected array $additionalFields = [
        'locked',
        'videos_duration',
        'videos_feedbacks_emojis',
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
        'rootItem',
        'children',
        'publishedChildren',
        'media',
        'currentUserEnrollment',
        'currentUserEnrollmentLog',
    ];

    protected array $fieldsTransformer = [
        'payload' => ProductItemPayloadTransformer::class,
    ];

    protected array $hiddenFieldsInTransformMany = [];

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

    public function includeLog(ProductItem $productItem): ?Item
    {
        $log = $productItem->log;

        return $this->item($log, new EnrollmentLogTransformer($this->request), 'log');
    }

    public function includeCurrentUserEnrollment(ProductItem $productItem): ?Item
    {
        $currentUserEnrollment = $productItem->currentUserEnrollment;

        return $this->item($currentUserEnrollment, new EnrollmentLogTransformer($this->request), 'currentUserEnrollment');
    }

    public function includeCurrentUserEnrollmentLog(ProductItem $productItem): ?Item
    {
        $currentUserEnrollmentLog = $productItem->currentUserEnrollmentLog;

        return $this->item($currentUserEnrollmentLog, new EnrollmentLogTransformer($this->request), 'currentUserEnrollmentLog');
    }

    public function includeRootItem(ProductItem $productItem): Item
    {
        $rootItem = $productItem->rootItem;

        return $this->item($rootItem, new self($this->request), 'rootItem');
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

    public function includeMedia(ProductItem $productItem): Collection
    {
        $media = [];
        if ($this->enrollment) {
            $media = $productItem->media;
        }

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function includeQuiz(ProductItem $productItem): Item
    {
        $quiz = $productItem->quiz;

        return $this->item($quiz, new QuizTransformer($this->request), 'quiz');
    }

    public function includeQuestions(ProductItem $productItem): Collection
    {
        $questions = $productItem->questions;

        return $this->collection($questions, new QuestionTransformer($this->request), 'questions');
    }

    public function addLocked($model): bool
    {
        return $this->productItemLockService && $this->productItemLockService->isLock($model);
    }

    public function addVideosDuration($model): null|array|Collection
    {
        return $model->duration === 0 ? null : (new DurationTransformer($this->request))->transform($model->duration);
    }

    public function addVideosFeedbacksEmojis($model): array
    {
        $cases = array_reverse(ReviewRate::cases());
        $feedbacks = [];
        foreach ($cases as $case) {
            $feedbacks[] = [
                'key' => $case->value,
                'name' => $case->name,
                'title' => $case->toPersian(),
                'emoji_url' => $case->toEmoji(),
                'icon' => $case->toIcon(),
                'color' => $case->toColor(),
                'fa_icon' => $case->toFaIcon(),
            ];
        }
        return $feedbacks;
    }
}
