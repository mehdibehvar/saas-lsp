<?php

namespace App\Core\RelatedEntity\Services;


use App\Core\Platform\Entities\Platform;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RelatedEntitiesService
{
    public static function update(Model $entity): void
    {
        $relatedEntityService = new self();
        $type = $relatedEntityService->getEntityType($entity);
        $relatedEntities = $relatedEntityService->getRelatedEntities($entity);

        if (!empty($relatedEntities->toArray()) and rand(1, 1000) > 1) {
            return;
        }

        $methodName = sprintf("find%sRelatedEntities", ucfirst(strtolower($type)));
        if (method_exists($relatedEntityService, $methodName)) {
            $relatedEntityService->{$methodName}($entity, $relatedEntities);
        }
    }

    public function findPostRelatedEntities(Post $post, ?RelatedEntity $relatedEntity = null): void
    {
        $categoryIds = $post->terms->where('type', 'category')->pluck('id')->toArray();

        $relatedPostEntities = DB::table('termmables')
            ->where('entity_type', get_class($post))
            ->where('entity_id', '!=', $post->id)
            ->where('term_type', 'category')
            ->whereIn('term_id', $categoryIds)
            ->take(10)
            ->pluck('entity_id')
            ->unique()
            ->toArray();

        if (is_null($relatedEntity)) {
            RelatedEntity::new(
                get_class($post),
                $post->id,
                get_class($post),
                array_values($relatedPostEntities),
            )->save();
        } else {
            $relatedEntity
                ->updateRelatedEntity(get_class($post), array_values($relatedPostEntities))
                ->save();
        }
    }

    public function getRelatedEntities(Model $entity)
    {
        return RelatedEntity::query()
            ->where('entity_type', get_class($entity))
            ->where('entity_id', $entity->id)
            ->first();
    }

    private function getEntityType(Model $entity): string
    {
        $entity = Platform::where('namespace', get_class($entity))->first();

        return $entity->slug;
    }
}
