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

namespace App\Modules\Support\Utility;

use App\Core\Persona\Entities\Persona;
use App\Modules\Support\Entities\Topic;

class TopicUtility
{
    public static function getEntityRouteData(Topic $topic): array
    {
        $entity    = $topic->entity;
        $modelData = config('support.model_map');

        if (self::isValidEntity($entity, $modelData)) {
            return self::generateEntityRouteData($entity, $modelData[$entity->getTable()]);
        }

        return [];
    }

    private static function isValidEntity($entity, $modelData): bool
    {
        return $entity && isset($modelData[$entity->getTable()]);
    }

    private static function generateEntityRouteData($entity, $entityData): array
    {
        if (isset($entityData['route']) && $entityData['route']) {
            if (Persona::class === $entityData['model']) {
                return [
                    'route'  => $entityData['route'],
                    'params' => $entity->id,
                ];
            }

            $routeParams = self::getRouteParams($entity);

            return [
                'route'    => $entityData['route'],
                'params'   => $routeParams,
                'property' => $entityData['property'] ?? null,
            ];
        }

        return [];
    }

    private static function getRouteParams($entity): array
    {
        return [
            'product'   => $entity->product->slug,
            'chapterId' => $entity->parent_id,
            'itemId'    => $entity->id,
        ];
    }
}
