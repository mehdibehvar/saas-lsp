<?php

namespace App\Core\WpImporter\Validations;

use App\Core\General\Contracts\EntityValidator;

class SiteValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'site_url' => 'required|url',
            'api_key' => 'required|string',
        ];
    }
}
