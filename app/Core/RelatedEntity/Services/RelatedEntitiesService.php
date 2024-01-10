<?php

namespace App\Core\RelatedEntity\Services;


use App\Models\BaseModel;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Entities\Setting;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\RelatedEntity\Jobs\FindPostRelatedEntitiesJob;
use App\Modules\CMS\Entities\Post;

class RelatedEntitiesService
{
    public static function update(BaseModel $entity): void
    {
        $relatedEntityService = new self();
        $type = $relatedEntityService->getEntityType($entity);
        $relatedEntities = $relatedEntityService->getRelatedEntities($entity);

        $updateFrequencyNumber = $relatedEntityService->getRelatedContentsUpdateFrequencyNumberFromSetting();
        if (!empty($relatedEntities?->toArray()) and rand(1, 1000) > $updateFrequencyNumber) {
            return;
        }

        $methodName = sprintf("find%sRelatedEntities", ucfirst(strtolower($type)));
        if (method_exists($relatedEntityService, $methodName)) {
            $relatedEntityService->{$methodName}($entity, $relatedEntities);
        }
    }

    public function findPostRelatedEntities(Post $post, ?RelatedEntity $relatedEntity = null): void
    {
        FindPostRelatedEntitiesJob::dispatch($post, $relatedEntity);
    }

    public function getRelatedEntities(BaseModel $entity)
    {
        return RelatedEntity::query()
            ->where('entity_type', $entity->getMorphClass())
            ->where('entity_id', $entity->id)
            ->first();
    }

    private function getEntityType(BaseModel $entity): string
    {
        $entity = Platform::where('namespace', get_class($entity))->first();

        return $entity->slug;
    }

    private function getRelatedContentsUpdateFrequencyNumberFromSetting(): int
    {
        return Setting::query()->where('key', 'related_contents_update_frequency')->first()?->value ?? 1;
    }
}
