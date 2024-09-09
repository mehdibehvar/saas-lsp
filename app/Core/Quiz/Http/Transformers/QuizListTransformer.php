<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Http\Resources\BaseResourceTransformer;

class QuizListTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'entity_title' => $this->entity->name_fa ?? $this->entity->name ?? $this->entity->title ?? EntitiesMap::toPersian($this->entity_type),
            'entity_subtitle' => $this->getEntitySubtitle(),
            'entity_subtitle_page_link' => $this->getEntityPageLink(),
            'questions_count' => $this->questions_count,
            'question_page_link' => route('core.quiz.manager', [
                'entity_type' => $this->entity_type,
                'entity_id' => $this->entity_id,
                'type' => $this->type,
                'is_wrapper' => $this->is_wrapper
            ]),
            'answersheets_count' => $this->answersheets_count,
            'answersheets_no_correction_count' => $this->answersheets_no_correction_count,
            'answersheet_page_link' => route('core.quiz.answersheet.list', ['quiz_id' => $this->id, 'entity_type' => $this->entity_type, 'entity_id' => $this->entity_id, 'menu' => 'lms']),
            'type_in_persian' => $this->type->toPersian(),
            'questions_sum_max_point' => $this->max_point ?? 0,
            'answersheets_avg_point' => $this->answersheets_sum_point ? round($this->answersheets_sum_point / $this->answersheets_count, 1) : 0,
        ];
    }

    private function getEntitySubtitle(): string
    {
        return match ($this->entity_type) {
            'lms_product_items' => $this->entity_id ?
                $this->entity->product->title :
                EntitiesMap::toPersian($this->entity_type),
            'core_personas' => $this->entity_id ?
                $this->entity->name :
                EntitiesMap::toPersian($this->entity_type),
        };
    }

    private function getEntityPageLink(): string
    {
        return match ($this->entity_type) {
            'lms_product_items' => $this->entity_id ?
                route('lms.product.editor', ['slug' => $this->entity->product->slug]) :
                route('lms.product.list'),
            'core_personas' => route('core.persona.list')
        };
    }
}
