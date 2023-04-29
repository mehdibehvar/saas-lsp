<?php

namespace App\Modules\Marketing\PageEditor\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Marketing\PageEditor\Enums\MetaType;

class PageMetaValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'route_name' => 'required|string',
            'entity_type' => 'nullable|string',
            'entity_id' => 'nullable|numeric',
            'meta_type' => 'required|in:'.implode(',', array_column(MetaType::cases(), 'value')),
            'meta_key' => 'required|string',
        ];
    }
}
