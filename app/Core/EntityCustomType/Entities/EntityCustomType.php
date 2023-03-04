<?php

namespace App\Core\EntityCustomType\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\EntityCustomType\Database\Factories\EntityCustomTypeFactory;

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
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $table = 'entity_custom_types';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Entity custom type', 'نوع موجودیت');
	}

    public static function newFactory()
    {
        return EntityCustomTypeFactory::new();
    }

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
