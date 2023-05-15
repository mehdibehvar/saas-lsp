<?php

namespace App\Core\Platform\Entities;

use App\Core\Platform\Enums\PlatformType;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property int $id
 * @property PlatformType $type
 * @property string $name_en
 * @property string $name_fa
 * @property string $slug
 * @property array $alternative_names
 * @property string $namespace
 * @property string $icon_class
 * @property string $route_name
 * @property string $description
 * @property integer $parent_id
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $deleted_at
 *
 * @property self $parent
 */
class Platform extends Model
{
    protected $table = 'core_platform';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
//        'type' => PlatformType::class,
        'alternative_names' => 'array'
    ];

    public function parent()
    {
        return $this->belongsTo(Platform::class, 'parent_id', 'id');
    }
}
