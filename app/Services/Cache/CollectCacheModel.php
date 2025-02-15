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

use App\Services\EntitiesMapService;
use App\Traits\CacheableModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CollectCacheModel
{
    private array $eventCacheKeyMap = [];

    private static ?self $instance = null;

    private function __construct()
    {
        $this->initializeEventMaps();
    }

    public static function getInstance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getAllModelListen(): array
    {
        return $this->eventCacheKeyMap;
    }

    public function getModelListen(string $modelNamespace): array
    {
        if (\array_key_exists($modelNamespace, $this->eventCacheKeyMap)) {
            return $this->eventCacheKeyMap[$modelNamespace];
        }

        return [];
    }

    public function getCacheKey(string $modelNamespace): array
    {
        if (\property_exists($modelNamespace, 'cacheKey')) {
            return $modelNamespace::$cacheKey;
        }

        return [];
    }

    public function initializeEventMaps(): void
    {
        try {
            if ($this->loadFromCache()) {
                return;
            }

            $this->buildAndCacheEventMaps();
        } catch (\InvalidArgumentException $e) {
            Log::error('Invalid argument during event maps initialization: ' . $e->getMessage(), ['exception' => $e]);
        } catch (\Exception $e) {
            Log::error('Failed to initialize event maps: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    private function loadFromCache(): bool
    {
        $cachedEventCacheKeyMap = Cache::get('eventCacheKeyMap');

        if (empty($cachedEventCacheKeyMap)) {
            return false;
        }

        if (!is_array($cachedEventCacheKeyMap)) {
            Log::warning('Cache key "eventCacheKeyMap" does not contain a valid array.');
            return false;
        }

        $this->eventCacheKeyMap = $cachedEventCacheKeyMap;

        return true;
    }

    private function buildAndCacheEventMaps(): void
    {
        $entities = EntitiesMapService::getInstance()->getMap();

        if (empty($entities) || !is_iterable($entities)) {
            throw new \InvalidArgumentException('Entities map is empty or not iterable.');
        }

        $eventCacheKeyMap = [];

        foreach ($entities as $entity) {
            try {
                $this->processEntity($entity, $eventCacheKeyMap);
            } catch (\InvalidArgumentException $e) {
                Log::warning('Invalid entity configuration: ' . $e->getMessage(), ['entity' => $entity, 'exception' => $e]);
                continue;
            } catch (\Exception $e) {
                Log::error('Unexpected error while processing entity: ' . $e->getMessage(), ['entity' => $entity, 'exception' => $e]);
                throw new \RuntimeException('Unexpected error during event maps building.', 0, $e);
            }
        }

        $this->cacheEventMaps($eventCacheKeyMap);
    }

    private function processEntity($entity, array &$eventCacheKeyMap): void
    {
        if (!$this->isValidCacheableEntity($entity)) {
            return;
        }

        $entityClass = $this->getEntityClass($entity);

        foreach ($entityClass::$cacheKey as $cacheKey) {
            $this->validateCacheKey($cacheKey, $entityClass);
            $this->updateEventMap($cacheKey, $entityClass, $eventCacheKeyMap);
        }
    }

    private function isValidCacheableEntity($entity): bool
    {
        if (is_object($entity)) {
            $entityClass = get_class($entity);
        } elseif (is_string($entity)) {
            $entityClass = $entity;
        } else {
            return false;
        }

        return class_exists($entityClass) &&
            in_array(CacheableModel::class, class_uses($entityClass), true) &&
            property_exists($entityClass, 'cacheKey') &&
            is_array($entityClass::$cacheKey);
    }

    private function getEntityClass($entity): string
    {
        if (is_object($entity)) {
            return get_class($entity);
        }

        if (is_string($entity) && class_exists($entity)) {
            return $entity;
        }

        throw new \InvalidArgumentException('Invalid entity detected. Must be a valid class name or object.');
    }

    private function validateCacheKey(array $cacheKey, string $entityClass): void
    {
        if (!isset($cacheKey['relatedEntity'])) {
            throw new \InvalidArgumentException("Missing 'relatedEntity' in cacheKey for entity {$entityClass}.");
        }

        if (!is_string($cacheKey['relatedEntity']) || !class_exists($cacheKey['relatedEntity'])) {
            throw new \InvalidArgumentException("Invalid 'relatedEntity' value in cacheKey for entity {$entityClass}.");
        }
    }

    private function updateEventMap(array $cacheKey, string $entityClass, array &$eventCacheKeyMap): void
    {
        $relatedEntity = $cacheKey['relatedEntity'];

        if (!isset($eventCacheKeyMap[$relatedEntity])) {
            $eventCacheKeyMap[$relatedEntity] = [];
        }

        if (!in_array($entityClass, $eventCacheKeyMap[$relatedEntity], true)) {
            $eventCacheKeyMap[$relatedEntity][] = $entityClass;
        }
    }

    private function cacheEventMaps(array $eventCacheKeyMap): void
    {
        $cacheTime = now()->addHour();

        try {
            Cache::put('eventCacheKeyMap', $eventCacheKeyMap, $cacheTime);
            $this->eventCacheKeyMap = $eventCacheKeyMap;

        } catch (\Exception $e) {
            Log::error('Failed to cache event maps: ' . $e->getMessage(), ['exception' => $e]);
            throw new \RuntimeException('Failed to cache event maps.', 0, $e);
        }
    }
}
