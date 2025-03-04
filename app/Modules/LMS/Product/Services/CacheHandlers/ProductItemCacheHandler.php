<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Services\CacheHandlers;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\Support\Entities\Topic;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

class ProductItemCacheHandler implements CacheHandler
{
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class = \get_class($relatedModel);
        $morphClass = (new ProductItem())->getMorphClass();
        return match (true) {
            $class === Quiz::class => (int) $relatedModel->product_item_id,
            $class === Question::class => (int) $relatedModel->quiz->product_item_id,
            $class === MediaLibrary::class && $relatedModel->model_type === $morphClass => (int) $relatedModel->model_id,
            $class === ProductItem::class => (int) $relatedModel->parent_id,
            $class === Review::class && $relatedModel->entity_type === $morphClass => (int) $relatedModel->entity_id,
            $class === Topic::class && $relatedModel->entity_type === $morphClass => (int) $relatedModel->entity_id,
            default => null
        };
    }

    public function questionCount(int $productItemId, string $eventName): int
    {
        return Question::query()
            ->whereHas(
                'quiz',
                static fn ($query) => $query
                    ->where('product_item_id', $productItemId)
            )
            ->count();
    }

    public function quizDuration(int $productItemId, string $eventName): int
    {
        $quiz = Quiz::query()
            ->where('product_item_id', $productItemId)
            ->first();

        return $quiz->max_duration ?? 0;
    }

    public function duration(int $productItemId, string $eventName): float
    {
        $morphClass = (new ProductItem())->getMorphClass();

        $productItem = ProductItem::withoutEvents(fn () => ProductItem::query()->find($productItemId));
        if (! $productItem) {
            return 0;
        }

        $query = MediaLibrary::query();
        if ($productItem->type === ProductItemType::Chapter) {
            $query->whereHasMorph(
                'model',
                [$morphClass],
                static fn ($query) => $query->where('parent_id', $productItemId)
            );
        } else {
            $query->where('model_type', $morphClass)
                ->where('model_id', $productItemId);
        }

        return (float) $query->sum('custom_properties->duration');
    }

    public function itemCount(int $productItemId, string $eventName): int
    {
        return ProductItem::query()
            ->where('parent_id', $productItemId)
            ->whereIn('type', [ProductItemType::Video, ProductItemType::Quiz, ProductItemType::Kata])
            ->whereNotNull('published_at')
            ->count();
    }

    public function mainVideo(int $productItemId, string $eventName): array
    {
        $productItem = ProductItem::withoutEvents(fn () => ProductItem::query()->find($productItemId));
        if (! $productItem) {
            return [];
        }

        return MediaTransformUtility::handle(
            $productItem,
            MediaCollectionEnum::VIDEO,
            MediaTransformTypeEnum::VIDEO
        );
    }

    public function reviews(int $productItemId, string $eventName): array
    {
        $eager = ['reviews' => fn ($query) => $query->where('status', ReviewStatus::PublicReview)];
        foreach (ReviewRate::cases() as $case) {
            $name = 'reviews as reviews_'.str($case->name)->snake()->value().'_count';
            $eager[$name] = fn ($query) => $query->where('status', ReviewStatus::PublicReview)->where('rate', $case);
        }

        $productItem = ProductItem::withoutEvents(
            fn () => ProductItem::query()
                ->where('id', $productItemId)
                ->where('type', ProductItemType::Video)
                ->withCount($eager)
                ->first()
        );

        if (! $productItem) {
            return [];
        }

        $reviews['total_count'] = $productItem->reviews_count;
        foreach (ReviewRate::cases() as $case) {
            $key = str($case->name)->snake()->value();
            $reviews[$case->name] = $productItem->{"reviews_{$key}_count"};
        }

        return $reviews;
    }

    public function topicCount(int $productItemId, string $eventName): int
    {
        return Topic::query()
            ->where('entity_type', (new ProductItem())->getMorphClass())
            ->where('entity_id', $productItemId)
            ->count();
    }
}
