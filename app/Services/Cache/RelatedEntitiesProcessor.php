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

class RelatedEntitiesProcessor
{
    public function __construct(
        private CollectCacheModel $collectCacheModel,
        private CacheKeyProcessor $cacheKeyProcessor
    ) {
    }

    public function process(string $modelClass, string $eventName, Model $model): array
    {
        $relatedEntities = $this->collectCacheModel->getModelListen($modelClass);
        if ('create' === $eventName
            && \array_key_exists($modelClass, $this->collectCacheModel->getAllModelListen())
            && !\in_array($modelClass, $relatedEntities, true)
        ) {
            $relatedEntities[] = $modelClass;
        }

        $updatedModels = [];

        foreach ($relatedEntities as $entityNamespace) {
            $this->cacheKeyProcessor->process($entityNamespace, $modelClass, $eventName, $model, $updatedModels);
        }

        return $updatedModels;
    }
}
