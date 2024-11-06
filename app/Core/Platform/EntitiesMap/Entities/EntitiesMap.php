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

namespace App\Core\Platform\EntitiesMap\Entities;

use App\Core\General\Utilities\DBUtilities;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

/**
 * @property int    $id
 * @property string $table_name
 * @property string $namespace
 * @property array  $payload
 */
class EntitiesMap extends BaseModel
{
    public $timestamps = false;

    protected static $entitiesMap;

    protected $table = 'core_entities_map';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public static function allCached()
    {
        return Cache::remember('entities_map', 60 * 60 * 24 * 7, static function () {
            return self::all();
        });
    }

    public static function getMap(): array
    {
        if (!DBUtilities::isEntitiesMapped()) {
            return [];
        }

        try {
            return Cache::remember('morph_map_relations', 60 * 60 * 24 * 365, static function () {
                return self::query()->pluck('namespace', 'table_name')->toArray();
            });
        } catch (\Exception|QueryException $e) {
            return [];
        }
    }

    public static function allTableName()
    {
        $map = self::getMap();

        return array_keys($map);
    }

    public static function toPersian($tableName): string
    {
        if (null === self::$entitiesMap) {
            self::$entitiesMap = self::allCached();
        }

        /** @var self $item */
        $item = self::$entitiesMap->where('table_name', '=', $tableName)->first();

        return $item->payload['toPersian'] ?? '';
    }

    public static function getNamespaceModel($tableName): ?string
    {
        return self::getMap()[$tableName] ?? null;
    }

    public static function getEntity(?string $entityType, ?int $entityId): ?BaseModelContract
    {
        if (null === $entityId || null === $entityType) {
            return null;
        }

        $modelNamespace = self::getNamespaceModel($entityType);
        if (!$modelNamespace || !method_exists($modelNamespace, 'query')) {
            return null;
        }

        return $modelNamespace::query()->find($entityId);
    }
}
