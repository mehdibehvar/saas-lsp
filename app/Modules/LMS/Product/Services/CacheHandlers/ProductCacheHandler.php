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

namespace App\Modules\LMS\Product\Services\CacheHandlers;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Quiz\Entities\Question;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Model;

class ProductCacheHandler
{
    public function relationId(Model $relatedModel): ?int
    {
        return match (\get_class($relatedModel)) {
            Enrollment::class   => $relatedModel->entity_id,
            ProductItem::class  => $relatedModel->product_id,
            Question::class     => $relatedModel->quiz->entity->product_id,
            MediaLibrary::class => $relatedModel->model->product_id,
            default             => null
        };
    }

    public function chapterCount(ProductItem $productItem, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productItem->product_id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function itemCount(ProductItem $productItem, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productItem->product_id)
            ->whereIn('type', [ProductItemType::Video, ProductItemType::Quiz, ProductItemType::Kata])
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function quizCount(ProductItem $productItem, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productItem->product_id)
            ->where('type', ProductItemType::Quiz)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function practiceCount(ProductItem $productItem, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productItem->product_id)
            ->where('type', ProductItemType::Kata)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function questionCount(Question $question, string $eventName): int
    {
        return Question::query()
            ->where('quiz_id', $question->quiz_id)
            ->count()
        ;
    }

    public function studentCount(Enrollment $enrollment, string $eventName): int
    {
        return Enrollment::query()
            ->where('entity_type', $enrollment->entity_type)
            ->where('entity_id', $enrollment->entity_id)
            ->whereNotNull('refunded_at')
            ->count()
        ;
    }

    public function duration(MediaLibrary $mediaLibrary, string $eventName): float
    {
        return MediaLibrary::query()
            ->whereHasMorph(
                'model',
                ['lms_product_items'],
                static fn ($query) => $query->where('product_id', $mediaLibrary->model->product_id)
            )
            ->sum('custom_properties->duration');
    }
}
