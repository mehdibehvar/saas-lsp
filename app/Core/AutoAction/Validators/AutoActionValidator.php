<?php

namespace App\Core\AutoAction\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class AutoActionValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'nullable|string|in:' . implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'event' => 'required|exists:core_events,id',
            'target_actions' => 'required|array',
            'target_actions.*' => 'in:' . implode(',', array_keys(config('autoAction.map', []))),
        ];
    }
}
