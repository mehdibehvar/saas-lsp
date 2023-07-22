<?php

namespace App\Core\RelatedEntity\Entities;

use App\Core\Platform\Entities\Platform;
use App\Core\RelatedEntity\Exceptions\Business\RelatedEntityApplicationException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int id
 * @property string entity_type
 * @property int entity_id
 * @property array related_entities
 * @property Carbon created_at
 * @property Carbon updated_at
 */
class RelatedEntity extends Model
{
    public $table = 'core_related_entities';

    protected $guarded = [];

    protected $casts = [
        'related_entities' => 'array',
    ];

    public static function new(string $entityType, int $entityId, string $relatedEntity, array $relatedEntityIds): self
    {
        $entity = Platform::where('namespace', $relatedEntity)->first();
        if (!$entity) {
            throw RelatedEntityApplicationException::entityTypeDoesNotExists();
        }

        $entityType = Platform::where('namespace', $entityType)->first();

        $existEntity = self::query()
            ->where('entity_type', $entityType->namespace)
            ->where('entity_id', $entityId)
            ->first();


        if ($existEntity) {
            $existEntity->updateRelatedEntity($entity->namespace, $relatedEntityIds);

            return $existEntity;
        } else {
            $relatedEntity = new self();
            $relatedEntity->entity_type = $entityType->namespace;
            $relatedEntity->entity_id = $entityId;
            $relatedEntity->related_entities = [$entity->slug => $relatedEntityIds];

            return $relatedEntity;
        }
    }

    public static function findByEntityTypeAndEntityId(string $entityType, int $entityId): self
    {
        return self::where('entity_type', $entityType)->where('entity_id', $entityId)->first();
    }

    public function updateRelatedEntity(string $relatedEntity, array $relatedEntityIds): self
    {
        $entity = Platform::where('namespace', $relatedEntity)->first();
        if (!$entity) {
            throw RelatedEntityApplicationException::entityTypeDoesNotExists();
        }
        $relatedEntities = json_decode($this->attributes['related_entities'] ?? '', true) ?? [];

        $relatedEntities[$entity->slug] = $relatedEntityIds;

        $this->attributes['related_entities'] = json_encode($relatedEntities);

        return $this;
    }

    public function getRelatedEntitiesObjectsAttribute()
    {
        $relatedEntities = json_decode($this->attributes['related_entities'] ?? '', true) ?? [];

        $entities = [];
        foreach ($relatedEntities as $entity => $relatedEntity) {
            $model = Platform::where('slug', $entity)->where('type', 'entity')->first()->namespace;
            $entities[$entity] = $model::findMany($relatedEntity);
        }

        return $entities;
    }

}
