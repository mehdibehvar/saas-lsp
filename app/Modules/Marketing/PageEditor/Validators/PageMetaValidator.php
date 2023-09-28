<?php

namespace App\Modules\Marketing\PageEditor\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\Marketing\PageEditor\Enums\MetaType;

class PageMetaValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'route_name' => 'required|string',
            'entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'meta_type' => 'required|in:'.implode(',', array_column(MetaType::cases(), 'value')),
            'meta_key' => 'required|string',
        ];
    }
}
