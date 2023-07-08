<?php

namespace App\Core\Platform\EntitiesMap\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Support\Facades\Cache;

/**
 * @property-read  int $id
 * @property string $table_name
 * @property string $namespace
 * @property array $payload
 */
class EntitiesMap extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'core_entities_map';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public $timestamps = false;

    public static function getMap()
    {
        return Cache::remember('morph-map-relations', 60 * 60 * 24 * 365, function () {
            return EntitiesMap::query()->pluck('namespace', 'table_name')->toArray();
        });
    }

    public static function getTableName(string $modelNamespace)
    {
        $map = self::getMap();

        return array_search($modelNamespace, $map) ?: null;
    }

    public static function getModelNameSpace(string $tableName)
    {
        $map = self::getMap();

        return $map[$tableName] ?? null;
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('EntitiesMap', 'مپ موجودیت ها');
    }
}
