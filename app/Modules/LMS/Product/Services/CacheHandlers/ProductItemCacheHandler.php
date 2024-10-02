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
use App\Core\Quiz\Entities\Quiz;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Model;

class ProductItemCacheHandler
{
    public function relationId(Model $relatedModel): ?int
    {
        return (int)match (\get_class($relatedModel)) {
            Quiz::class         => (int)$relatedModel->entity_id,
            Question::class     => (int)$relatedModel->quiz->entity_id,
            MediaLibrary::class => (int)$relatedModel->model_id,
            default             => null
        };
    }

    public function questionCount(int $productItemId, string $eventName): int
    {
        return Question::query()
            ->whereHas(
                'quiz',
                static fn ($query) => $query
                    ->where('entity_type', (new ProductItem())->getMorphClass())
                    ->where('entity_id', $productItemId)
            )
            ->count()
        ;
    }

    public function quizDuration(int $productItemId, string $eventName): int
    {
        $quiz = Quiz::query()
            ->where('entity_type', (new ProductItem())->getMorphClass())
            ->where('entity_id', $productItemId)
            ->first();

        return $quiz->max_duration ?? 0;
    }

    public function duration(int $productItemId, string $eventName): float
    {
        return MediaLibrary::query()
            ->where('model_type', (new ProductItem())->getMorphClass())
            ->where('model_id', $productItemId)
            ->sum('custom_properties->duration')
        ;
    }
}
