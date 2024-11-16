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

namespace App\Core\Quiz\Services\CacheHandlers;

use App\Core\Quiz\Entities\Answer;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

class QuestionCacheHandler implements CacheHandler
{
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class = \get_class($relatedModel);

        return match (true) {
            Answer::class === $class => (int) $relatedModel->question_id,
            default                  => null
        };
    }

    public function answerCount(int $questionId, string $eventName): int
    {
        return Answer::query()
            ->where('question_id', $questionId)
            ->count()
        ;
    }
}
