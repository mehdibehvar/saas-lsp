<?php

namespace App\Core\Platform\EntitiesMap\Entities;

use App\Core\General\Utilities\DBUtilities;
use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @property-read  int $id
 * @property string $table_name
 * @property string $namespace
 * @property array $payload
 */
class EntitiesMap extends BaseModel
{
    protected static $entitiesMap;

    protected $table = 'core_entities_map';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public $timestamps = false;

    public static function allCached()
    {
        return Cache::remember('entities_map', 60 * 60 * 24 * 7, function () {
            return self::all();
        });
    }

    public static function getMap()
    {
        $morphMapTableExists = Cache::rememberForever('entities_map_exists', static function () {
            if (!DBUtilities::isConnectionOk()) {
                return false;
            }

            return DB::table('core_entities_map')->exists();
        });

        if (!$morphMapTableExists) {
            return [];
        }

        try {
            return Cache::remember('morph_map_relations', 60 * 60 * 24 * 365, function () {
                return EntitiesMap::query()->pluck('namespace', 'table_name')->toArray();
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
        if (self::$entitiesMap === null) {
            self::$entitiesMap = EntitiesMap::allCached();
        }

        /** @var self $item */
        $item = self::$entitiesMap->where('table_name', '=', $tableName)->first();

        return $item->payload['toPersian'] ?? '';
    }

    public static function getNamespaceModel($tableName): ?string
    {
        return self::getMap()[$tableName] ?? null;
    }

    public static function getEntity($entityType, $entityId): ?Model
    {
        $modelNamespace = self::getNamespaceModel($entityType);
        if (!$modelNamespace || !method_exists($modelNamespace, 'query')) {
            return null;
        }

        return $modelNamespace::query()->find($entityId);
    }
}
