<?php

namespace App\Core\General\Services\EntityMap\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 * @method static getNamespace(?string $key, string $type = 'name_en')
 * @method static enforceMorphMap()
 * @method static exists(?string $key, string $type = 'name_en')
 * @method static toPersian(?string $key, string $type = 'name_en')
 * @method static getNameEn(?string $key, string $type = 'namespace')
 * @method static getSlug(?string $key, string $type = 'name_en')
 * @method static getEntity(?string $key, ?int $id, string $type = 'name_en')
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
