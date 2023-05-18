<?php

namespace App\Core\General\Services\EntityMap\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 * @method static getNamespace(string $key)
 * @method static exists(string $key)
 * @method static toPersian(string $key)
 * @method static getEntityTypeByNamespace(string $namespace)
 * @method static getSlug(string $key)
 * @method static getEntity(string $key, int $id)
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
