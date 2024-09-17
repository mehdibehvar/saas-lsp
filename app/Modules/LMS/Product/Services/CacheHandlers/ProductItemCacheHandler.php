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
use Illuminate\Database\Eloquent\Model;

class ProductItemCacheHandler
{
    public function relationId(Model $relatedModel): ?int
    {
        return match (\get_class($relatedModel)) {
            Quiz::class         => $relatedModel->entity_id,
            Question::class     => $relatedModel->quiz->entity_id,
            MediaLibrary::class => $relatedModel->model_id,
            default             => null
        };
    }

    public function questionCount(Question $question, string $eventName): int
    {
        return Question::query()
            ->where('quiz_id', $question->quiz_id)
            ->count()
        ;
    }

    public function quizDuration(Quiz $quiz, string $eventName): int
    {
        return $quiz->max_duration ?? 0;
    }

    public function duration(MediaLibrary $mediaLibrary, string $eventName): float
    {
        return MediaLibrary::query()
            ->where('model_type', $mediaLibrary->model_type)
            ->where('model_id', $mediaLibrary->model_id)
            ->sum('custom_properties->duration')
        ;
    }
}
