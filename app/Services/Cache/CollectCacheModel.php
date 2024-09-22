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

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Support\Facades\Cache;

class CollectCacheModel
{
    private array $eventMap = [];

    private array $eventCacheKeyMap = [];

    private static ?self $instance = null;

    private function __construct()
    {
        $this->handle();
    }

    public static function getInstance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getModelListen(string $modelNamespace): array
    {
        if (\array_key_exists($modelNamespace, $this->eventMap)) {
            return $this->eventMap[$modelNamespace];
        }

        return [];
    }

    public function getCacheKey(string $modelNamespace)
    {
        if (\array_key_exists($modelNamespace, $this->eventCacheKeyMap)) {
            return $this->eventCacheKeyMap[$modelNamespace];
        }

        return [];
    }

    private function handle(): void
    {

        if (Cache::has('eventCacheKeyMap') && Cache::has('eventMap')) {
            $this->eventCacheKeyMap = Cache::get('eventCacheKeyMap');
            $this->eventMap = Cache::get('eventMap');

            return;
        }

        $entities = EntitiesMap::getMap();

        $eventCacheKeyMap = [];
        $eventMap = [];
        foreach ($entities as $entity) {
            if (property_exists($entity, 'cacheKey') && \is_array($entity::$cacheKey)) {
                $eventCacheKeyMap[$entity] = $entity::$cacheKey;
                foreach ($entity::$cacheKey as $cacheKey) {
                    if (!isset($cacheKey['relatedEntity'])) {
                        throw new \Exception('doesnt set related model in cacheKey.');
                    }

                    if (!\in_array($entity, $eventMap[$cacheKey['relatedEntity']] ?? [], true)) {
                        $eventMap[$cacheKey['relatedEntity']][] = $entity;
                    }
                }
            }
        }
        Cache::remember('eventCacheKeyMap', now()->addHour(), function () use ($eventCacheKeyMap) {
            $this->eventCacheKeyMap = $eventCacheKeyMap;
            return $eventCacheKeyMap;
        });
        Cache::remember('eventMap', now()->addHour(), function () use ($eventMap) {
            $this->eventMap = $eventMap;
            return $eventMap;
        });
    }
}
