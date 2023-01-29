<?php

namespace App\Core\WpImporter\Validations;

use Core\Contracts\EntityValidator;

class StartImportValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:users,categories,tags,posts,comments',
        ];
    }
}
