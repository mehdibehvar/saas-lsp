<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Http\Resources\BaseResourceTransformer;

class AnswersheetListTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->id,
            'entity_title' => $this->quiz->entity->name_fa ?? $this->quiz->entity->name ?? $this->quiz->entity->title ?? EntitiesMap::toPersian($this->entity_type),
            'entity_subtitle' => $this->getEntitySubtitle(),
            'user' => $this->user,
            'status_in_persian' => $this->status->toPersian(),
            'status_class' => $this->status->toClass(),
            'duration' => $this->duration,
            'point' => $this->point ?? 0,
            'quiz_type_in_persian' => $this->quiz->type->toPersian()
        ];
    }

    private function getEntitySubtitle(): string
    {
        return match ($this->quiz->entity_type) {
            'lms_product_items' => $this->quiz->entity_id ?
                $this->quiz->entity->product->title :
                EntitiesMap::toPersian($this->entity_type),
            'core_personas' => $this->quiz->entity_id ?
                $this->quiz->entity->name :
                EntitiesMap::toPersian($this->entity_type),
        };
    }
}
