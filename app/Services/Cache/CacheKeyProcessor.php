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

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

class CacheKeyProcessor
{
    public function __construct(
        private CollectCacheModel $collectCacheModel,
        private CacheValueUpdater $cacheValueUpdater
    ) {
    }

    public function process(string $entityNamespace, string $modelClass, string $eventName, Model $model, array &$updatedModels): void
    {
        $cacheKeys = $this->collectCacheModel->getCacheKey($entityNamespace);

        foreach ($cacheKeys as $cacheKey) {
            if ($cacheKey['relatedEntity'] === $modelClass || ('create' === $eventName && $modelClass === $entityNamespace)) {
                $this->cacheValueUpdater->update($entityNamespace, $cacheKey, $eventName, $model, $updatedModels);
            }
        }
    }
}
