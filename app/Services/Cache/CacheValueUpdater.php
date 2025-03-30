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
use Illuminate\Support\Facades\Log;

class CacheValueUpdater
{
    public function update(string $entityNamespace, array $cacheKey, string $eventName, Model $model, array &$updatedModels): void
    {
        try {
            $cacheKeyName    = $cacheKey['key'];
            $handler         = CacheHandlerBuilder::makeHandler($entityNamespace, $cacheKeyName);
            $relatedEntityId = $handler->getHostModelID($model);
            if ('create' === $eventName && $entityNamespace === \get_class($model)) {
                $relatedEntityId = $model->id;
            }
            if (!$relatedEntityId) {
                return;
            }
            $value                                                                 = $handler->call($relatedEntityId, $eventName)->cast($cacheKey['cast'])->getValue();
            $updatedModels["{$entityNamespace},{$relatedEntityId}"][$cacheKeyName] = $value;
        } catch (\Exception $e) {
            Log::warning("Failed to update cache value for {$entityNamespace}:{$cacheKeyName}. Error: " . $e->getMessage());
        }
    }
}
