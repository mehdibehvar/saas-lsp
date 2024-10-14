<?php

declare(strict_types=1);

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

class EloquentEventCacheManager
{
    public function __construct(
        private RelatedEntitiesProcessor $relatedEntitiesProcessor,
        private CacheUpdater $cacheUpdater
    ) {

    }

    public function handle(string $eventName, Model $model): void
    {
        $eventName = $this->extractEventName($eventName);

        $modelClass = \get_class($model);

        try {
            $updatedModels = $this->relatedEntitiesProcessor->process($modelClass, $eventName, $model);
            if (!empty($updatedModels)) {
                $this->cacheUpdater->updateCaches($updatedModels);
            }
        } catch (\Exception $e) {
            Log::error("Error updating cache for event {$eventName} on model {$modelClass}: ".$e->getMessage());
        }
    }

    public function extractEventName(string $eventName): string
    {
        return str($eventName)->between('eloquent.', ':')->value();
    }
}
