<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

class CacheKeyProcessor
{
    public function __construct(
        private CollectCacheModel $collectCacheModel,
        private CacheValueUpdater $cacheValueUpdater
    ) {}

    public function process(string $entityNamespace, string $modelClass, string $eventName, Model $model, array &$updatedModels): void
    {
        $cacheKeys = $this->collectCacheModel->getCacheKey($entityNamespace);

        foreach ($cacheKeys as $cacheKeyName => $cacheKeyItem) {
            if ($cacheKeyItem['relatedEntity'] === $modelClass || ($eventName === 'create' && $modelClass === $entityNamespace)) {
                $this->cacheValueUpdater->update($entityNamespace, $cacheKeyName, $cacheKeyItem, $eventName, $model, $updatedModels);
            }
        }
    }
}
