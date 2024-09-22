<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CacheValueUpdater
{
    public function update(string $entityNamespace, string $cacheKeyName, array $cacheKeyItem, string $eventName, Model $model, array &$updatedModels): void
    {
        try {
            $handler = CacheHandlerBuilder::makeHandler($entityNamespace, $cacheKeyName);
            $relatedEntityId = $handler->getRelationId($model);
            $value = $handler->call($relatedEntityId, $eventName)->cast($cacheKeyItem['cast'])->getValue();
            $updatedModels["{$entityNamespace},{$relatedEntityId}"][$cacheKeyName] = $value;
        } catch (\Exception $e) {
            Log::warning("Failed to update cache value for {$entityNamespace}:{$cacheKeyName}. Error: " . $e->getMessage());
        }
    }
}
