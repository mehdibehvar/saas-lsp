<?php

namespace App\Core\EntityCustomTypes\Entities;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int $creator_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $entity_type
 * @property id $entity_id
 * @property string $description
 * @property json $meta
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Model $entity
 * @property User $creator
 */
class EntityCustomType extends Model
{
    protected $table = 'entity_custom_types';

    protected $guarded = ['id'];

    protected $casts = [
        'meta' => 'array'
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function getEntityNameAttribute()
    {
        $map = config('entityCustomType.model_map', []);

        return array_search($this->entity, $map);
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
