<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class SignalValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|string|in:likes,dislikes,views,rates,bookmarks',
            'value' => 'required',
        ];
    }
}
