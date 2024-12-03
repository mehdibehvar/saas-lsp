<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

class RelatedEntitiesProcessor
{
    public function __construct(
        private CollectCacheModel $collectCacheModel,
        private CacheKeyProcessor $cacheKeyProcessor
    ) {}

    public function process(string $modelClass, string $eventName, Model $model): array
    {
        $relatedEntities = $this->collectCacheModel->getModelListen($modelClass);
        if ($eventName === 'create' && array_key_exists($modelClass, $this->collectCacheModel->getAllModelListen())) {
            $relatedEntities[] = $modelClass;
        }

        $updatedModels = [];

        foreach ($relatedEntities as $entityNamespace) {
            $this->cacheKeyProcessor->process($entityNamespace, $modelClass, $eventName, $model, $updatedModels);
        }

        return $updatedModels;
    }
}
