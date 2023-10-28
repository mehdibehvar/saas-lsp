<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class WorkflowUploadBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'banner' => 'required'
        ];
    }
}
