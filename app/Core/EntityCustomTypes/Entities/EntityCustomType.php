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
 * @property string $entity
 * @property string $description
 * @property json $payload
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $creator
 */
class EntityCustomType extends Model
{
    protected $table = 'entity_custom_types';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array'
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getEntityNameAttribute()
    {
        $map = config('entityCustomType.model_map', []);

        return array_search($this->entity, $map);
    }
}
