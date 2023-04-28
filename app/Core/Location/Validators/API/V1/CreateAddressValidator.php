<?php

namespace App\Core\Location\Validators\API\V1;

use App\Core\General\Contracts\EntityValidator;

class CreateAddressValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|min:2',
            'content' => 'required',
            'video' => 'nullable|url',
            'entity_type' => 'nullable',
            'entity_id' => 'nullable',
            'custom_voices' => 'nullable|array',
        ];
    }
}
