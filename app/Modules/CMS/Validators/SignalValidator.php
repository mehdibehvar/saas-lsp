<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class SignalValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|string|in:like,dislike,visit,rate,bookmark',
            'value' => 'required',
        ];
    }
}
