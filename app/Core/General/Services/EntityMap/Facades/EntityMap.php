<?php

namespace App\Core\General\Services\EntityMap\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 * @method static getNamespace(string $entity_type)
 * @method static exists(string $entity_type)
 * @method static toPersian(string $entity_type)
 * @method static getSlug(string $entity_type)
 * @method static getEntity(string $entityType, int $entityId)
 *
 * @see \App\Core\General\Services\EntityMap\EntityMap
 */
class EntityMap extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Core\General\Services\EntityMap\EntityMap::class;
    }
}
