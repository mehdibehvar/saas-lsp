<?php

namespace App\Modules\Survey\Validators\Admin;

use App\Core\General\Contracts\EntityValidator;

class CreateCandidateValidator extends EntityValidator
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
            'unique_id' => 'string|size:32'
        ];
    }
}
