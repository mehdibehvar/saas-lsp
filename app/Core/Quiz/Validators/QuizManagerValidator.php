<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Enums\QuizType;

class QuizManagerValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'required|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'is_wrapper' => 'nullable|in:0,1',
            'type' => 'nullable|in:' . implode(',', array_column(QuizType::cases(), 'value')),
        ];
    }
}
