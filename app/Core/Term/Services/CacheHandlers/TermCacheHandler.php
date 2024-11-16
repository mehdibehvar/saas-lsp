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

namespace App\Core\Term\Services\CacheHandlers;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Term\Entities\Term;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

class TermCacheHandler implements CacheHandler
{
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class = \get_class($relatedModel);
        $morphClass = (new Term())->getMorphClass();
        return match (true) {
            $class === MediaLibrary::class && $relatedModel->model_type === $morphClass  => (int)$relatedModel->model_id,
            default             => null
        };
    }

    public function thumbnail(int $termId, string $eventName): array
    {
        $term = Term::withoutEvents(fn () => Term::query()->find($termId));
        return MediaTransformUtility::handle(
            $term,
            MediaCollectionEnum::IMAGE,
            MediaTransformTypeEnum::IMAGE
        );
    }
}
